<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan batas waktu reservasi pada transaksi sewa
        Schema::table('rentals', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable();
        });

        // Menyesuaikan pencatatan pembayaran oleh Penyewa dan Admin
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('submitted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('recorded_by')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('submitted_by');
            $table->foreignId('recorded_by')->nullable(false)->change();
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};
