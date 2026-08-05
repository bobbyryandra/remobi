<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorSettlementItem extends Model
{
    protected $fillable = [
        'settlement_id',
        'booking_id',
        'tanggal',
        'hari',
        'tarif_sewa',
        'vendor_cost',
        'margin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function settlement(): BelongsTo
    {
        return $this->belongsTo(VendorSettlement::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
