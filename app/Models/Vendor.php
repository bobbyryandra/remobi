<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'npwp',
        'kontak_person',
        'telepon',
        'email',
        'bank_nama',
        'bank_rekening',
        'status',
    ];

    public function contracts(): HasMany
    {
        return $this->hasMany(VendorContract::class);
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(VendorSettlement::class);
    }
}
