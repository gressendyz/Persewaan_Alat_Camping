<?php

namespace App\Services;

use DateTimeImmutable;

class HitungDenda
{
    // Menghitung telat berapa hari
    public function hariTerlambat(string $batasKembali, string $tanggalKembali): int
    {
        $batas = new DateTimeImmutable($batasKembali);
        $kembali = new DateTimeImmutable($tanggalKembali);

        if ($kembali <= $batas) {
            return 0; // tidak telat
        }

        return $batas->diff($kembali)->days;
    }

    // Menghitung uang denda
    public function dendaTerlambat(int $hari, int $hargaPerHari, int $jumlah): int
    {
        return $hari * $hargaPerHari * $jumlah;
    }
}
