<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'payroll_period_id',
    'employee_id',
    'gaji_pokok',
    'tunjangan',
    'bpjs_kesehatan',
    'bpjs_ketenagakerjaan',
    'pph',
    'thr',
    'lembur',
    'potongan',
    'total_diterima',
    'catatan',
])]
class PayrollItem extends Model
{
    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
