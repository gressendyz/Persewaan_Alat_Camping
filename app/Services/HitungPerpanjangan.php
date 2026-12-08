<?php

namespace App\Services;

use DateTimeImmutable;

class HitungPerpanjangan
{
    // Menghitung tambah berapa hari
    public function hariTambahan(string $tanggalLama, string $tanggalBaru): int
    {
        $lama = new DateTimeImmutable($tanggalLama);
        $baru = new DateTimeImmutable($tanggalBaru);

        if ($baru <= $lama) {
            return 0; // tanggal baru tidak lebih lama
        }

        return $lama->diff($baru)->days;
    }

    // Menghitung biaya tambahan
    public function biayaTambahan(int $hari, int $hargaPerHari, int $jumlah): int
    {
        return $hari * $hargaPerHari * $jumlah;
    }
}
