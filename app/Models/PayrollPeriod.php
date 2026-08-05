<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'periode',
    'tgl_mulai',
    'tgl_selesai',
    'tgl_bayar',
    'total_gaji',
    'total_tunjangan',
    'total_bpjs',
    'total_pph',
    'total_thr',
    'total_diterima',
    'status',
    'catatan',
])]
class PayrollPeriod extends Model
{
    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'tgl_bayar' => 'date',
        ];
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }
}
