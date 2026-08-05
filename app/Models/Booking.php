<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'no_booking',
        'customer_id',
        'unit_id',
        'driver_id',
        'package_id',
        'tipe',
        'tgl_mulai',
        'tgl_selesai',
        'durasi_hari',
        'tarif_per_hari',
        'subtotal',
        'ppn_rate',
        'ppn_amount',
        'total',
        'dp',
        'denda',
        'extra_charge',
        'vendor_cost',
        'vendor_margin',
        'is_vendor_unit',
        'vendor_settlement_id',
        'status',
        'catatan',
        'billing_cycle',
        'billing_day',
        'contract_signed_at',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'is_vendor_unit' => 'boolean',
            'contract_signed_at' => 'datetime',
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

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
