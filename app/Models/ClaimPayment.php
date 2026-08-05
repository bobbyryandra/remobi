<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'claim_id',
    'amount',
    'paid_at',
    'metode',
])]
class ClaimPayment extends Model
{
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function insuranceClaim()
    {
        return $this->belongsTo(InsuranceClaim::class, 'claim_id');
    }
}
