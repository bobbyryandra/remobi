<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'tipe',
        'jumlah',
        'ppn_amount',
        'dasar_pengenaan_pajak',
        'metode',
        'tgl_bayar',
        'referensi',
        'catatan',
        'midtrans_transaction_id',
        'midtrans_payment_url',
        'midtrans_status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_bayar' => 'date',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
