<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HandoverDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'handover_id',
        'rental_detail_id',
        'item_id',
        'quantity',
        'condition_note',
    ];

    public function handover()
    {
        return $this->belongsTo(Handover::class, 'handover_id');
    }

    public function item()
    {
        return $this->belongsTo(Perlengkapan::class, 'item_id');
    }

    // Aktifkan setelah model RentalDetail (T1) masuk ke develop
    // public function rentalDetail()
    // {
    //     return $this->belongsTo(RentalDetail::class, 'rental_detail_id');
    // }
}
