<?php

namespace App\Services;

use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\RentalReturn;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalReturnService
{
    public function __construct(private HitungDenda $hitungDenda) {}

    /**
     * $items berbentuk: [rental_detail_id => ['baik' => 1, 'rusak' => 0, 'hilang' => 1, 'note' => '...']]
     */
    public function process(
        int $rentalId,
        int $adminId,
        string $returnedAt,
        array $items,
        float $damageFee = 0,
        ?string $note = null
    ): RentalReturn {
        return DB::transaction(function () use (
            $rentalId,
            $adminId,
            $returnedAt,
            $items,
            $damageFee,
            $note
        ) {
            // 1. Kunci baris sewa supaya tidak diproses dua kali bersamaan
            $rental = Rental::query()
                ->with('details')
                ->lockForUpdate()
                ->findOrFail($rentalId);

            if ($rental->status !== 'handed_over') {
                throw ValidationException::withMessages([
                    'rental_id' => 'Hanya sewa yang sudah diserahkan yang bisa dikembalikan.',
                ]);
            }

            if (RentalReturn::where('rental_id', $rental->id)->exists()) {
                throw ValidationException::withMessages([
                    'rental_id' => 'Sewa ini sudah pernah dicatat pengembaliannya.',
                ]);
            }

            if ($returnedAt < $rental->tanggal_mulai->toDateString()) {
                throw ValidationException::withMessages([
                    'returned_at' => 'Tanggal kembali tidak boleh sebelum tanggal mulai sewa.',
                ]);
            }

            // 2. Hitung telat berapa hari
            $hariTelat = $this->hitungDenda->hariTerlambat(
                $rental->tanggal_kembali_rencana->toDateString(),
                $returnedAt
            );

            // 3. Cek tiap alat dan hitung denda telat
            $baris = [];
            $dendaTelat = 0;

            foreach ($rental->details as $detail) {
                $input = $items[$detail->id] ?? [];
                $baik = (int) ($input['baik'] ?? 0);
                $rusak = (int) ($input['rusak'] ?? 0);
                $hilang = (int) ($input['hilang'] ?? 0);

                if (
                    $baik < 0 || $rusak < 0 || $hilang < 0
                    || $baik + $rusak + $hilang !== (int) $detail->jumlah
                ) {
                    throw ValidationException::withMessages([
                        "items.{$detail->id}" => "Jumlah baik + rusak + hilang harus sama dengan jumlah disewa ({$detail->jumlah}).",
                    ]);
                }

                $dendaTelat += $this->hitungDenda->dendaTerlambat(
                    $hariTelat,
                    (int) round((float) $detail->tarif_harian),
                    (int) $detail->jumlah
                );

                $baris[] = [
                    'rental_detail_id' => $detail->id,
                    'perlengkapan_id' => $detail->perlengkapan_id,
                    'qty_good' => $baik,
                    'qty_damaged' => $rusak,
                    'qty_lost' => $hilang,
                    'note' => $input['note'] ?? null,
                ];
            }

            // 4. Simpan header pengembalian
            $pengembalian = RentalReturn::create([
                'rental_id' => $rental->id,
                'admin_id' => $adminId,
                'returned_at' => $returnedAt,
                'days_late' => $hariTelat,
                'late_fee' => $dendaTelat,
                'damage_fee' => $damageFee,
                'total_fee' => $dendaTelat + $damageFee,
                'note' => $note,
            ]);

            // 5. Simpan detail dan perbarui stok
            foreach ($baris as $row) {
                $pengembalian->details()->create($row);

                $alat = Perlengkapan::query()
                    ->lockForUpdate()
                    ->findOrFail($row['perlengkapan_id']);

                // Hanya yang kondisinya baik yang siap disewa lagi
                $alat->increment('stok_tersedia', $row['qty_good']);

                // Yang hilang dikurangkan dari total stok
                if ($row['qty_lost'] > 0) {
                    $alat->decrement('stok_total', $row['qty_lost']);
                }
            }

            // 6. Tandai sewa selesai (status tidak ada di $fillable, jadi diisi langsung)
            $rental->status = 'selesai';
            $rental->save();

            return $pengembalian;
        });
    }
}
