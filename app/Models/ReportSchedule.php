<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'report_id',
    'frequency',
    'day_of_week',
    'day_of_month',
    'recipients',
    'is_active',
    'last_run_at',
])]
class ReportSchedule extends Model
{
    protected function casts(): array
    {
        return [
            'recipients' => 'array',
            'is_active' => 'boolean',
            'last_run_at' => 'datetime',
        ];
    }

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }
}
