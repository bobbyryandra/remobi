<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'periode',
    'ppn_keluaran',
    'ppn_masukan',
    'status',
])]
class TaxReport extends Model
{
}
