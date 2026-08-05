<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelPolicy extends Model
{
    protected $fillable = [
        'booking_id',
        'fuel_level_start',
        'fuel_level_end',
        'fuel_charge',
        'notes',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
