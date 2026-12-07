<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handover extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'admin_id',
        'handed_over_at',
        'identity_checked_at',
    ];

    protected $casts = [
        'handed_over_at'      => 'datetime',
        'identity_checked_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function details()
    {
        return $this->hasMany(HandoverDetail::class, 'handover_id');
    }

    // Aktifkan setelah model Rental (T1) masuk ke develop
    // public function rental()
    // {
    //     return $this->belongsTo(Rental::class, 'rental_id');
    // }
}
