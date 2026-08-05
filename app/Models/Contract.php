<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'booking_id',
        'no_kontrak',
        'tgl_mulai',
        'tgl_akhir',
        'jenis_jaminan',
        'nomor_jaminan',
        'syarat',
        'file_url',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_akhir' => 'date',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
