<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalReturnDetail extends Model
{
    // Kolom yang boleh diisi massal
    protected $fillable = [
        'rental_return_id',
        'rental_detail_id',
        'perlengkapan_id',
        'qty_good',
        'qty_damaged',
        'qty_lost',
        'note',
    ];

    protected $casts = [
        'qty_good' => 'integer',
        'qty_damaged' => 'integer',
        'qty_lost' => 'integer',
    ];

    // Baris ini bagian dari pengembalian yang mana
    public function rentalReturn(): BelongsTo
    {
        return $this->belongsTo(RentalReturn::class);
    }

    // Baris sewa asal (jumlah yang disewa)
    public function rentalDetail(): BelongsTo
    {
        return $this->belongsTo(RentalDetail::class);
    }

    // Alat yang dikembalikan
    public function perlengkapan(): BelongsTo
    {
        return $this->belongsTo(Perlengkapan::class);
    }
}
