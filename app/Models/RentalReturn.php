<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalReturn extends Model
{
    // Kolom yang boleh diisi massal
    protected $fillable = [
        'rental_id',
        'admin_id',
        'returned_at',
        'days_late',
        'late_fee',
        'damage_fee',
        'total_fee',
        'note',
    ];

    protected $casts = [
        'returned_at' => 'date',
        'days_late' => 'integer',
        'late_fee' => 'decimal:2',
        'damage_fee' => 'decimal:2',
        'total_fee' => 'decimal:2',
    ];

    // Pengembalian ini milik sewa yang mana
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    // Admin yang mencatat
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    // Satu pengembalian punya banyak baris detail (per alat)
    public function details(): HasMany
    {
        return $this->hasMany(RentalReturnDetail::class);
    }
}
