<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'admin_id',
        'tanggal_kembali',
        'kondisi_barang',
        'denda',
        'catatan',
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
