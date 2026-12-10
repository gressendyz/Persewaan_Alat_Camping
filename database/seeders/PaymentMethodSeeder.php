<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            'QRIS' => 'Pembayaran menggunakan QRIS.',
            'Transfer Bank BCA' => 'Pembayaran melalui transfer ke Bank BCA.',
            'Tunai' => 'Pembayaran tunai kepada pengelola.',
        ];

        foreach ($methods as $name => $description) {
            PaymentMethod::firstOrCreate(
                ['name' => $name],
                [
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        }
    }
}
