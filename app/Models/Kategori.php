<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    // Nama tabel disamakan dengan migration (kategori_alats)
    protected $table = 'kategori_alats';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    // Satu kategori punya banyak perlengkapan
    public function perlengkapans(): HasMany
    {
        return $this->hasMany(Perlengkapan::class, 'kategori_id');
    }
}
