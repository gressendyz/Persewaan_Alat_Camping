<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_returns', function (Blueprint $table) {
            $table->id();
            // Sewa yang dikembalikan; unique = satu sewa hanya dikembalikan sekali
            $table->foreignId('rental_id')
                ->unique()
                ->constrained('rentals')
                ->restrictOnDelete();
            // Admin yang mencatat pengembalian
            $table->foreignId('admin_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->date('returned_at');
            $table->unsignedInteger('days_late')->default(0);
            $table->decimal('late_fee', 14, 2)->default(0);
            $table->decimal('damage_fee', 14, 2)->default(0);
            $table->decimal('total_fee', 14, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_returns');
    }
};
