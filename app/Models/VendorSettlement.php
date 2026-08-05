<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VendorSettlement extends Model
{
    protected $fillable = [
        'vendor_id',
        'periode_type',
        'booking_id',
        'periode_mulai',
        'periode_selesai',
        'total_hari',
        'total_revenue',
        'total_vendor_cost',
        'total_margin',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(VendorSettlementItem::class);
    }
}
