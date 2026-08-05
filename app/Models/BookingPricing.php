<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'booking_id',
    'base_rate',
    'seasonal_multiplier',
    'promo_discount',
    'corporate_rate',
    'final_rate',
    'ppn',
    'total',
])]
class BookingPricing extends Model
{
    protected $table = 'booking_pricing';

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
