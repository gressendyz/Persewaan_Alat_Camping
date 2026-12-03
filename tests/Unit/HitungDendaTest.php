<?php

namespace Tests\Unit;

use App\Services\HitungDenda;
use PHPUnit\Framework\TestCase;

class HitungDendaTest extends TestCase
{
    // Kembali pas di batas waktu = telat 0 hari
    public function test_tepat_waktu_tidak_telat(): void
    {
        $hitung = new HitungDenda();

        $this->assertSame(0, $hitung->hariTerlambat('2026-12-10', '2026-12-10'));
    }

    // Batas tanggal 10, kembali tanggal 13 = telat 3 hari
    public function test_telat_tiga_hari(): void
    {
        $hitung = new HitungDenda();

        $this->assertSame(3, $hitung->hariTerlambat('2026-12-10', '2026-12-13'));
    }

    // 3 hari x 50.000 x 2 barang = 300.000
    public function test_total_denda(): void
    {
        $hitung = new HitungDenda();

        $this->assertSame(300000, $hitung->dendaTerlambat(3, 50000, 2));
    }
}
