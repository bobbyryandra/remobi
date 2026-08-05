<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nik',
    'nama',
    'jabatan',
    'tipe',
    'gaji_pokok',
    'tunjangan',
    'bpjs_kesehatan',
    'bpjs_ketenagakerjaan',
    'pph_per_bulan',
    'npwp',
    'status',
    'tgl_masuk',
    'tgl_keluar',
    'catatan',
])]
class Employee extends Model
{
    protected function casts(): array
    {
        return [
            'tgl_masuk' => 'date',
            'tgl_keluar' => 'date',
            'gaji_pokok' => 'decimal:12,2',
        ];
    }

    public function payrollItems(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }
}
