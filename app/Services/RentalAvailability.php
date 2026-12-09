<?php

namespace App\Services;

use App\Models\Perlengkapan;
use App\Models\Rental;
use Carbon\CarbonImmutable;

class RentalAvailability
{
    public function available(Perlengkapan $alat, string $mulai, string $kembali): int
    {
        $reservasi = Rental::query()
            ->join('rental_details', 'rental_details.rental_id', '=', 'rentals.id')
            ->where('rental_details.perlengkapan_id', $alat->id)
            ->where(function ($query) {
                $query->where('rentals.status', 'disetujui')

                     // Pesanan yang bukti pembayarannya sedang diperiksa Admin
                    ->orWhere('rentals.status', 'menunggu_verifikasi')

                    // Pesanan yang masih berada dalam batas waktu pembayaran
                    ->orWhere(function ($query) {
                        $query->where('rentals.status', 'menunggu_pembayaran')
                            ->whereNotNull('rentals.expires_at')
                            ->where('rentals.expires_at', '>', now());
                    });
            })
            ->where('rentals.tanggal_mulai', '<=', $kembali)
            ->where('rentals.tanggal_kembali_rencana', '>=', $mulai)
            ->get([
                'rentals.tanggal_mulai',
                'rentals.tanggal_kembali_rencana',
                'rental_details.jumlah',
            ]);

        $perubahanPerTanggal = [$mulai => 0];

        foreach ($reservasi as $sewa) {
            $awal = max($mulai, $sewa->tanggal_mulai->toDateString());
            $akhir = min($kembali, $sewa->tanggal_kembali_rencana->toDateString());

            // Unit kembali tersedia sehari setelah tanggal kembali.
            $tanggalTersedia = CarbonImmutable::parse($akhir)
                ->addDay()
                ->toDateString();

            $jumlah = (int) $sewa->jumlah;

            $perubahanPerTanggal[$awal] =
                ($perubahanPerTanggal[$awal] ?? 0) + $jumlah;

            $perubahanPerTanggal[$tanggalTersedia] =
                ($perubahanPerTanggal[$tanggalTersedia] ?? 0) - $jumlah;
        }

        ksort($perubahanPerTanggal);

        $jumlahTerpesan = 0;
        $puncakTerpesan = 0;

        foreach ($perubahanPerTanggal as $tanggal => $perubahan) {
            if ($tanggal > $kembali) {
                break;
            }

            $jumlahTerpesan += $perubahan;
            $puncakTerpesan = max($puncakTerpesan, $jumlahTerpesan);
        }

        return max(0, (int) $alat->stok_tersedia - $puncakTerpesan);
    }
}
