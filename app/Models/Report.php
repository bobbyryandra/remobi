<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'type',
    'parameters',
    'file_url',
    'status',
    'generated_at',
])]
class Report extends Model
{
    protected function casts(): array
    {
        return [
            'parameters' => 'array',
            'generated_at' => 'datetime',
        ];
    }

    public function schedules()
    {
        return $this->hasMany(ReportSchedule::class, 'report_id');
    }
}
