<?php

namespace App\Models;

// Menggunakan class Model dari Laravel Eloquent
use Illuminate\Database\Eloquent\Model;

// Model untuk menghubungkan aplikasi dengan tabel payment_methods
class PaymentMethod extends Model
{
    // Menentukan nama tabel yang digunakan oleh model
    protected $table = 'payment_methods';

    // Menentukan kolom yang boleh diisi menggunakan mass assignment
    protected $fillable = [
        'name',         // Nama metode pembayaran
        'description',  // Deskripsi metode pembayaran
        'is_active',    // Status aktif atau tidak aktif
    ];

    // Mengubah tipe data kolom ketika data diambil dari database
    protected $casts = [
        'is_active' => 'boolean', // Status dibaca sebagai true atau false
    ];
}
