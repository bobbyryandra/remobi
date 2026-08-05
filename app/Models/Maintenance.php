<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'unit_id',
        'tipe',
        'km_saat_ini',
        'biaya',
        'tgl_service',
        'keterangan',
        'bengkel',
        'nota_url',
    ];

    protected function casts(): array
    {
        return [
            'tgl_service' => 'date',
        ];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}
