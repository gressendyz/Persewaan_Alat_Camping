<?php

namespace App\Models;

// Menggunakan class Model dari Laravel Eloquent
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Model untuk menghubungkan aplikasi dengan tabel payment_methods
class PaymentMethod extends Model
{
    // Menentukan nama tabel yang digunakan oleh model
    protected $table = 'payment_methods';

    // Menentukan kolom yang boleh diisi menggunakan mass assignment
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    // Mengubah tipe data kolom ketika data diambil dari database
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relasi bahwa satu metode pembayaran dapat digunakan pada banyak transaksi pembayaran
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
