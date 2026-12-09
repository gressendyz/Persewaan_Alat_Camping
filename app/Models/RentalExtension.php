<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalExtension extends Model
{
    // Kolom yang boleh diisi massal
    protected $fillable = [
        'rental_id',
        'user_id',
        'payment_method_id',
        'old_end_date',
        'new_end_date',
        'extra_days',
        'extra_fee',
        'status',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'old_end_date' => 'date',
        'new_end_date' => 'date',
        'extra_days' => 'integer',
        'extra_fee' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    // Sewa yang diperpanjang
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }

    // Penyewa yang mengajukan
    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Metode pembayaran biaya tambahan
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // Admin yang menyetujui atau menolak
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
