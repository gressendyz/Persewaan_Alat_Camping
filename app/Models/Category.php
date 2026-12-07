<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    // Satu kategori punya banyak perlengkapan
    public function perlengkapans(): HasMany
    {
        return $this->hasMany(Perlengkapan::class, 'kategori_id');
    }
}
