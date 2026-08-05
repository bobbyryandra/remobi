<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtilizationReport extends Model
{
    protected $fillable = [
        'unit_id',
        'period_start',
        'period_end',
        'total_days',
        'booked_days',
        'available_days',
        'utilization_rate',
        'revenue_total',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
