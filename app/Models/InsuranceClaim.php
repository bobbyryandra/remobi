<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'booking_id',
    'unit_id',
    'policy_id',
    'tgl_kejadian',
    'deskripsi',
    'lokasi',
    'status',
])]
class InsuranceClaim extends Model
{
    protected function casts(): array
    {
        return [
            'tgl_kejadian' => 'date',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function claimDocuments()
    {
        return $this->hasMany(ClaimDocument::class);
    }

    public function claimEstimates()
    {
        return $this->hasMany(ClaimEstimate::class);
    }

    public function claimPayments()
    {
        return $this->hasMany(ClaimPayment::class);
    }
}
