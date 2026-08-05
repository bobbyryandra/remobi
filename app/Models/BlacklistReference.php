<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'no_ktp',
    'no_sim',
    'nama',
    'reason',
])]
class BlacklistReference extends Model
{
}
