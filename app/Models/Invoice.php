<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'booking_id',
    'no_invoice',
    'dpp',
    'ppn_rate',
    'ppn_amount',
    'total',
    'status',
    'due_date',
])]
class Invoice extends Model
{
    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
