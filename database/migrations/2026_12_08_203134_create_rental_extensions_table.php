<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_extensions', function (Blueprint $table) {
            $table->id();
            // Sewa yang diperpanjang (tidak unique: satu sewa boleh diperpanjang lebih dari sekali)
            $table->foreignId('rental_id')
                ->constrained('rentals')
                ->restrictOnDelete();
            // Penyewa yang mengajukan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            // Metode pembayaran biaya tambahan (data master M2)
            $table->foreignId('payment_method_id')
                ->constrained('payment_methods')
                ->restrictOnDelete();
            $table->date('old_end_date');
            $table->date('new_end_date');
            $table->unsignedInteger('extra_days');
            $table->decimal('extra_fee', 14, 2);
            // diajukan -> disetujui / ditolak
            $table->string('status', 20)->default('diajukan');
            // Admin yang memproses; kosong selama belum diproses
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_extensions');
    }
};
