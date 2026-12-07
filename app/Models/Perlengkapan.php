<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perlengkapan extends Model
{
    use HasFactory;

    protected $table = 'perlengkapans';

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

    protected $casts = [
        'tarif_harian' => 'decimal:2',
        'is_active'    => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    // Aktifkan / sesuaikan jika model DetailSewa / RentalDetail dari Gressendy sudah ada
    // public function rentalDetails()
    // {
    //     return $this->hasMany(RentalDetail::class, 'item_id');
    // }
}
