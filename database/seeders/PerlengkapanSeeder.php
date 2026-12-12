<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Perlengkapan;
use Illuminate\Database\Seeder;

class PerlengkapanSeeder extends Seeder
{
    public function run(): void
    {
        // Data awal: kategori => daftar perlengkapan
        $data = [
            'Tenda' => [
                ['kode' => 'TND-001', 'nama' => 'Tenda Dome Kapasitas 4 Orang', 'stok_total' => 8, 'tarif_harian' => 50000],
                ['kode' => 'TND-002', 'nama' => 'Tenda Dome Kapasitas 2 Orang', 'stok_total' => 10, 'tarif_harian' => 35000],
            ],
            'Tas dan Carrier' => [
                ['kode' => 'CRR-001', 'nama' => 'Carrier 60 Liter', 'stok_total' => 12, 'tarif_harian' => 25000],
                ['kode' => 'CRR-002', 'nama' => 'Daypack 30 Liter', 'stok_total' => 10, 'tarif_harian' => 15000],
            ],
            'Perlengkapan Tidur' => [
                ['kode' => 'TDR-001', 'nama' => 'Sleeping Bag', 'stok_total' => 15, 'tarif_harian' => 15000],
                ['kode' => 'TDR-002', 'nama' => 'Matras Gulung', 'stok_total' => 15, 'tarif_harian' => 8000],
            ],
            'Alat Masak' => [
                ['kode' => 'MSK-001', 'nama' => 'Kompor Portable', 'stok_total' => 10, 'tarif_harian' => 12000],
                ['kode' => 'MSK-002', 'nama' => 'Nesting Set', 'stok_total' => 10, 'tarif_harian' => 10000],
            ],
            'Penerangan' => [
                ['kode' => 'LMP-001', 'nama' => 'Headlamp', 'stok_total' => 12, 'tarif_harian' => 7000],
                ['kode' => 'LMP-002', 'nama' => 'Lampu Tenda LED', 'stok_total' => 10, 'tarif_harian' => 8000],
            ],
        ];

        foreach ($data as $namaKategori => $daftarAlat) {
            // Ambil kategori, kalau belum ada langsung dibuat
            $kategori = Category::firstOrCreate(
                ['name' => $namaKategori],
                ['description' => 'Kategori ' . $namaKategori]
            );

            foreach ($daftarAlat as $alat) {
                // Cek berdasarkan kode supaya seeder aman dijalankan berulang kali
                Perlengkapan::firstOrCreate(
                    ['kode' => $alat['kode']],
                    [
                        'kategori_id' => $kategori->id,
                        'nama' => $alat['nama'],
                        'deskripsi' => $alat['nama'] . ' untuk kebutuhan camping.',
                        'stok_total' => $alat['stok_total'],
                        // Awalnya semua stok tersedia
                        'stok_tersedia' => $alat['stok_total'],
                        'tarif_harian' => $alat['tarif_harian'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}

