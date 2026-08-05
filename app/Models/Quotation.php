<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'unit_id',
        'booking_id',
        'no_quotation',
        'nama_customer',
        'perusahaan',
        'telp_customer',
        'email_customer',
        'nama_unit',
        'plat_nomor',
        'tipe',
        'tgl_mulai',
        'tgl_selesai',
        'durasi_hari',
        'tarif_per_hari',
        'subtotal',
        'ppn_rate',
        'ppn_amount',
        'extra_charge',
        'extra_charge_desc',
        'discount',
        'total',
        'status',
        'valid_until',
        'catatan',
        'syarat_ketentuan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai'   => 'date',
            'tgl_selesai' => 'date',
            'valid_until' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Generate next quotation number: Q-YYYYMM-0001
     */
    public static function generateNumber(): string
    {
        $prefix = 'Q-' . now()->format('Ym') . '-';
        $latest = static::where('no_quotation', 'like', $prefix . '%')
            ->orderBy('no_quotation', 'desc')
            ->first();

        $next = 1;
        if ($latest) {
            $seq = (int) substr($latest->no_quotation, strlen($prefix));
            $next = $seq + 1;
        }

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
