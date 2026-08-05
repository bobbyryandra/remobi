<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorContract extends Model
{
    protected $fillable = [
        'vendor_id',
        'unit_id',
        'nomor_kontrak',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe_biaya',
        'nilai_biaya',
        'settlement_cycle',
        'with_driver',
        'driver_cost_per_day',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'with_driver' => 'boolean',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
