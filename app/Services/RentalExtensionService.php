<?php

namespace App\Services;

use App\Models\PaymentMethod;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\RentalExtension;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalExtensionService
{
    // Batas tambahan hari untuk satu pengajuan (usulan, boleh disesuaikan kelompok)
    public const MAKS_HARI_TAMBAHAN = 7;

    public function __construct(private HitungPerpanjangan $hitung) {}

    // Penyewa mengajukan perpanjangan
    public function request(
        int $rentalId,
        int $userId,
        string $newEndDate,
        int $paymentMethodId
    ): RentalExtension {
        return DB::transaction(function () use ($rentalId, $userId, $newEndDate, $paymentMethodId) {
            $rental = Rental::query()
                ->with('details')
                ->lockForUpdate()
                ->findOrFail($rentalId);

            if ((int) $rental->user_id !== $userId) {
                throw ValidationException::withMessages([
                    'rental_id' => 'Sewa ini bukan milik Anda.',
                ]);
            }

            if ($rental->status !== 'handed_over') {
                throw ValidationException::withMessages([
                    'rental_id' => 'Hanya sewa yang sedang berjalan yang bisa diperpanjang.',
                ]);
            }

            if (RentalExtension::where('rental_id', $rental->id)
                ->where('status', 'diajukan')
                ->exists()
            ) {
                throw ValidationException::withMessages([
                    'rental_id' => 'Masih ada pengajuan perpanjangan yang belum diproses.',
                ]);
            }

            if (! PaymentMethod::where('is_active', true)->whereKey($paymentMethodId)->exists()) {
                throw ValidationException::withMessages([
                    'payment_method_id' => 'Metode pembayaran tidak tersedia.',
                ]);
            }

            $oldEnd = $rental->tanggal_kembali_rencana->toDateString();
            $hari = $this->hitung->hariTambahan($oldEnd, $newEndDate);

            if ($hari < 1) {
                throw ValidationException::withMessages([
                    'new_end_date' => 'Tanggal kembali baru harus setelah batas kembali sekarang.',
                ]);
            }

            if ($hari > self::MAKS_HARI_TAMBAHAN) {
                throw ValidationException::withMessages([
                    'new_end_date' => 'Perpanjangan maksimal ' . self::MAKS_HARI_TAMBAHAN . ' hari per pengajuan.',
                ]);
            }

            // Biaya = jumlah hari x tarif x jumlah unit, dijumlahkan untuk semua alat
            $biaya = 0;
            foreach ($rental->details as $detail) {
                $biaya += $this->hitung->biayaTambahan(
                    $hari,
                    (int) round((float) $detail->tarif_harian),
                    (int) $detail->jumlah
                );
            }

            return RentalExtension::create([
                'rental_id' => $rental->id,
                'user_id' => $userId,
                'payment_method_id' => $paymentMethodId,
                'old_end_date' => $oldEnd,
                'new_end_date' => $newEndDate,
                'extra_days' => $hari,
                'extra_fee' => $biaya,
                'status' => 'diajukan',
            ]);
        });
    }

    // Admin menyetujui atau menolak
    public function decide(int $extensionId, int $adminId, string $decision): RentalExtension
    {
        if (! in_array($decision, ['disetujui', 'ditolak'], true)) {
            throw ValidationException::withMessages([
                'decision' => 'Keputusan tidak valid.',
            ]);
        }

        return DB::transaction(function () use ($extensionId, $adminId, $decision) {
            $extension = RentalExtension::query()
                ->lockForUpdate()
                ->findOrFail($extensionId);

            if ($extension->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan ini sudah diproses.',
                ]);
            }

            if ($decision === 'disetujui') {
                $rental = Rental::query()
                    ->with('details')
                    ->lockForUpdate()
                    ->findOrFail($extension->rental_id);

                if (
                    $rental->status !== 'handed_over'
                    || $rental->tanggal_kembali_rencana->toDateString() !== $extension->old_end_date->toDateString()
                ) {
                    throw ValidationException::withMessages([
                        'decision' => 'Data sewa sudah berubah, pengajuan tidak bisa disetujui.',
                    ]);
                }

                $this->pastikanAlatTersedia($rental, $extension);

                $rental->tanggal_kembali_rencana = $extension->new_end_date->toDateString();
                $rental->total_biaya = round((float) $rental->total_biaya + (float) $extension->extra_fee, 2);
                $rental->save();
            }

            $extension->status = $decision;
            $extension->processed_by = $adminId;
            $extension->processed_at = now();
            $extension->save();

            return $extension;
        });
    }

    // Pastikan alat tidak bentrok dengan pesanan lain pada tanggal tambahan
    private function pastikanAlatTersedia(Rental $rental, RentalExtension $extension): void
    {
        $oldEnd = $extension->old_end_date->toDateString();
        $newEnd = $extension->new_end_date->toDateString();

        foreach ($rental->details as $detail) {
            $alat = Perlengkapan::query()->lockForUpdate()->findOrFail($detail->perlengkapan_id);

            // Total unit alat ini yang sudah dipesan penyewa lain pada tanggal tambahan
            $dipesan = (int) DB::table('rentals')
                ->join('rental_details', 'rental_details.rental_id', '=', 'rentals.id')
                ->where('rental_details.perlengkapan_id', $alat->id)
                ->where('rentals.status', 'disetujui')
                ->where('rentals.id', '!=', $rental->id)
                ->where('rentals.tanggal_mulai', '<=', $newEnd)
                ->where('rentals.tanggal_kembali_rencana', '>', $oldEnd)
                ->sum('rental_details.jumlah');

            // Stok di gudang harus cukup untuk pesanan lain itu
            if ($dipesan > (int) $alat->stok_tersedia) {
                throw ValidationException::withMessages([
                    'decision' => "{$alat->nama} sudah dipesan penyewa lain pada tanggal tambahan.",
                ]);
            }
        }
    }
}
