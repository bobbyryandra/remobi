<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'booking_id',
        'tipe',
        'original_name',
        'file_url',
        'catatan',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
