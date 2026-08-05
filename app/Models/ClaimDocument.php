<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'claim_id',
    'tipe',
    'file_url',
])]
class ClaimDocument extends Model
{
    public function insuranceClaim()
    {
        return $this->belongsTo(InsuranceClaim::class, 'claim_id');
    }
}
