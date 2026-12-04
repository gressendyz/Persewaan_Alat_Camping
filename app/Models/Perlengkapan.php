<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perlengkapan extends Model
{
    // Kolom yang boleh diisi massal (create/update)
    protected $fillable = [
        'kategori_id',
        'kode',
        'nama',
        'deskripsi',
        'stok_total',
        'stok_tersedia',
        'tarif_harian',
        'is_active',
    ];

    // Ubah tipe data otomatis saat diambil dari database
    protected $casts = [
        'is_active' => 'boolean',
        'tarif_harian' => 'decimal:2',
    ];

    // Satu perlengkapan dimiliki oleh satu kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
