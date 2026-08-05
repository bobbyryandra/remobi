<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvancedAnalytic extends Model
{
    protected $fillable = [
        'metric_name',
        'metric_value',
        'period_start',
        'period_end',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'metadata' => 'array',
        ];
    }
}
