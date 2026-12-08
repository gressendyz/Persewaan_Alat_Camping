<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_kembali_rencana');
            $table->string('status', 20)->default('menunggu');
            $table->decimal('total_biaya', 14, 2);
            $table->timestamps();
        });

        Schema::create('rental_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('perlengkapan_id')
                ->constrained('perlengkapans')
                ->restrictOnDelete();
            $table->integer('jumlah');
            $table->decimal('tarif_harian', 12, 2);
            $table->timestamps();

            $table->unique(['rental_id', 'perlengkapan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_details');
        Schema::dropIfExists('rentals');
    }
};
