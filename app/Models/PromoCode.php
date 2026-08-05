<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'kode',
    'tipe',
    'nilai',
    'min_booking',
    'max_discount',
    'kuota',
    'berlaku_mulai',
    'berlaku_selesai',
    'is_active',
])]
class PromoCode extends Model
{
    protected function casts(): array
    {
        return [
            'berlaku_mulai' => 'date',
            'berlaku_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
