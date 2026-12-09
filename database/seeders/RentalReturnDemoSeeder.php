<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Handover;
use App\Models\HandoverDetail;
use App\Models\Perlengkapan;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RentalReturnDemoSeeder extends Seeder
{
    public function run(): void
    {
        $penyewa = User::where('email', 'penyewa@example.test')->firstOrFail();
        $admin = User::where('email', 'admin@example.test')->firstOrFail();

        // Jangan buat dua kali kalau seeder dijalankan ulang
        if (Rental::where('user_id', $penyewa->id)
            ->where('tanggal_mulai', '2026-12-01')
            ->exists()
        ) {
            return;
        }

        DB::transaction(function () use ($penyewa, $admin) {
            $kategoriTenda = Category::firstOrCreate(
                ['name' => 'Tenda'],
                ['description' => 'Tenda camping berbagai kapasitas.', 'is_active' => true]
            );
            $kategoriTidur = Category::firstOrCreate(
                ['name' => 'Perlengkapan Tidur'],
                ['description' => 'Matras dan sleeping bag.', 'is_active' => true]
            );

            $tenda = Perlengkapan::firstOrCreate(
                ['kode' => 'TND-001'],
                [
                    'kategori_id' => $kategoriTenda->id,
                    'nama' => 'Tenda Dome Kapasitas 4 Orang',
                    'deskripsi' => 'Tenda dome untuk 4 orang.',
                    'stok_total' => 8,
                    'stok_tersedia' => 8,
                    'tarif_harian' => 50000,
                    'is_active' => true,
                ]
            );
            $sleepingBag = Perlengkapan::firstOrCreate(
                ['kode' => 'TDR-001'],
                [
                    'kategori_id' => $kategoriTidur->id,
                    'nama' => 'Sleeping Bag',
                    'deskripsi' => 'Sleeping bag untuk camping.',
                    'stok_total' => 15,
                    'stok_tersedia' => 15,
                    'tarif_harian' => 15000,
                    'is_active' => true,
                ]
            );

            // Sewa 1-5 Desember (4 hari): 2 tenda + 3 sleeping bag
            // 2 x 50.000 x 4 = 400.000 ; 3 x 15.000 x 4 = 180.000
            $rental = new Rental([
                'tanggal_mulai' => '2026-12-01',
                'tanggal_kembali_rencana' => '2026-12-05',
                'total_biaya' => 580000,
            ]);
            $rental->user()->associate($penyewa);
            $rental->status = 'handed_over';
            $rental->save();

            $detailTenda = $rental->details()->create([
                'perlengkapan_id' => $tenda->id,
                'jumlah' => 2,
                'tarif_harian' => 50000,
            ]);
            $detailTidur = $rental->details()->create([
                'perlengkapan_id' => $sleepingBag->id,
                'jumlah' => 3,
                'tarif_harian' => 15000,
            ]);

            // Catatan serah terima, supaya sama dengan alur T3
            $handover = Handover::create([
                'rental_id' => $rental->id,
                'admin_id' => $admin->id,
                'handed_over_at' => '2026-12-01 09:00:00',
                'identity_checked_at' => '2026-12-01 09:00:00',
            ]);

            foreach ([[$detailTenda, $tenda], [$detailTidur, $sleepingBag]] as [$detail, $alat]) {
                HandoverDetail::create([
                    'handover_id' => $handover->id,
                    'rental_detail_id' => $detail->id,
                    'item_id' => $alat->id,
                    'quantity' => $detail->jumlah,
                ]);

                // Alat yang dibawa keluar mengurangi stok tersedia
                $alat->decrement('stok_tersedia', $detail->jumlah);
            }
        });
    }
}
