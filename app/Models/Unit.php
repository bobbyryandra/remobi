<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'plat_nomor',
        'merk',
        'model',
        'tahun',
        'warna',
        'harga_perolehan',
        'metode_beli',
        'ownership_type',
        'vendor_contract_id',
        'status',
        'km_sekarang',
        'stnk_expired_date',
        'kir_expired_date',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
