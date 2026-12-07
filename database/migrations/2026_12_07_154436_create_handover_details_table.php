<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handover_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handover_id')->constrained('handovers')->cascadeOnDelete();
            // FK ke rental_details (UK: satu baris detail sewa hanya diserahkan sekali)
            $table->unsignedBigInteger('rental_detail_id')->unique();
            // Mengacu ke tabel master alat milikmu (perlengkapans)
            $table->foreignId('item_id')->constrained('perlengkapans')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_details');
    }
};
