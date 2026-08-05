<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'booking_id',
        'tipe',
        'status',
        'km',
        'bbm_liter',
        'fuel_policy',
        'fuel_denda',
        'kondisi_notes',
        'foto_url',
        'checked_by',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function checker()
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
