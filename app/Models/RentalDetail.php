<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalDetail extends Model
{
    protected $fillable = [
        'perlengkapan_id',
        'jumlah',
        'tarif_harian',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tarif_harian' => 'decimal:2',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function perlengkapan(): BelongsTo
    {
        return $this->belongsTo(Perlengkapan::class);
    }
}
