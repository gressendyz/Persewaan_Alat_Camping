<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            // FK ke rentals (UK: satu penyewaan maksimal satu transaksi serah terima)
            // Dibuat unsignedBigInteger + unique dulu agar tidak error sebelum migration T1 masuk
            $table->unsignedBigInteger('rental_id')->unique();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->timestamp('handed_over_at');
            $table->timestamp('identity_checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handovers');
    }
};
