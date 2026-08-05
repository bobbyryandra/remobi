<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'claim_id',
    'item',
    'biaya',
    'approved',
])]
class ClaimEstimate extends Model
{
    protected function casts(): array
    {
        return [
            'approved' => 'boolean',
        ];
    }

    public function insuranceClaim()
    {
        return $this->belongsTo(InsuranceClaim::class, 'claim_id');
    }
}
