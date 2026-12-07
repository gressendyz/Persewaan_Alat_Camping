<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perlengkapans', function (Blueprint $table) {
            $table->id();
            // FK ke kategori_alats; restrict supaya kategori yang masih dipakai tidak bisa dihapus
            $table->foreignId('kategori_id')
                ->constrained('kategori_alats')
                ->restrictOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('stok_total');
            $table->unsignedInteger('stok_tersedia');
            $table->decimal('tarif_harian', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perlengkapans');
    }
};
