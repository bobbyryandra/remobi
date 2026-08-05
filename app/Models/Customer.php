<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nama',
        'no_ktp',
        'no_sim',
        'alamat',
        'telp',
        'tipe',
        'perusahaan',
        'risk_score',
        'risk_notes',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
