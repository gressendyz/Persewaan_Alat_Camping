<?php

namespace App\Console\Commands;

use App\Models\Rental;
use App\Models\Payment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireUnpaidRentals extends Command
{
    protected $signature = 'rentals:expire-unpaid';

    protected $description = 'Membatalkan pesanan penyewaan yang melewati batas pembayaran';

    public function handle(): int
    {
        Rental::query()
            ->where('status', 'menunggu_pembayaran')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($rentals) {
                foreach ($rentals as $rental) {
                    DB::transaction(function () use ($rental) {
                        $pesanan = Rental::whereKey($rental->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$pesanan ||
                            $pesanan->status !== 'menunggu_pembayaran' ||
                            !$pesanan->expires_at ||
                            $pesanan->expires_at->isFuture()
                        ) {
                            return;
                        }

                        // Mengubah status pesanan menjadi kedaluwarsa
                        $pesanan->status = 'kedaluwarsa';
                        $pesanan->expires_at = null;
                        $pesanan->save();

                        // Mengubah status pembayaran jika sudah dibuat
                        Payment::where('rental_id', $pesanan->id)
                            ->where('status', 'menunggu_pembayaran')
                            ->update([
                                'status' => 'kedaluwarsa',
                            ]);
                    });
                }
            });

        $this->info('Pemeriksaan pesanan kedaluwarsa selesai.');

        return self::SUCCESS;
    }
}
