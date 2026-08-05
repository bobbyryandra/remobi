<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'nama',
        'no_sim',
        'telp',
        'alamat',
        'shift',
        'tarif_harian',
        'tarif_overtime',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
