<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_return_details', function (Blueprint $table) {
            $table->id();
            // Pengembalian induknya; ikut terhapus kalau header dihapus
            $table->foreignId('rental_return_id')
                ->constrained('rental_returns')
                ->cascadeOnDelete();
            // Baris detail sewa yang dikembalikan; unique = satu baris hanya sekali
            $table->foreignId('rental_detail_id')
                ->unique()
                ->constrained('rental_details')
                ->restrictOnDelete();
            // Alat yang dikembalikan
            $table->foreignId('perlengkapan_id')
                ->constrained('perlengkapans')
                ->restrictOnDelete();
            $table->unsignedInteger('qty_good')->default(0);
            $table->unsignedInteger('qty_damaged')->default(0);
            $table->unsignedInteger('qty_lost')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_return_details');
    }
};
