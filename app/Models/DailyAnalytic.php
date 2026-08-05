<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'date',
    'total_revenue',
    'total_bookings',
    'total_units_rented',
    'total_new_customers',
    'total_expenses',
    'total_vendor_cost',
    'net_profit',
    'data',
])]
class DailyAnalytic extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'data' => 'array',
        ];
    }
}
