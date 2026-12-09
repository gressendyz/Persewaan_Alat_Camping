<?php

namespace Tests\Unit;

use App\Services\HitungPerpanjangan;
use PHPUnit\Framework\TestCase;

class HitungPerpanjanganTest extends TestCase
{
    // Dari tanggal 10 ke 12 = tambah 2 hari
    public function test_tambah_dua_hari(): void
    {
        $hitung = new HitungPerpanjangan();

        $this->assertSame(2, $hitung->hariTambahan('2026-12-10', '2026-12-12'));
    }

    // Tanggal baru lebih awal = 0 hari
    public function test_tanggal_lebih_awal_tidak_dihitung(): void
    {
        $hitung = new HitungPerpanjangan();

        $this->assertSame(0, $hitung->hariTambahan('2026-12-10', '2026-12-08'));
    }

    // 2 hari x 50.000 x 2 barang = 200.000
    public function test_total_biaya(): void
    {
        $hitung = new HitungPerpanjangan();

        $this->assertSame(200000, $hitung->biayaTambahan(2, 50000, 2));
    }
}
