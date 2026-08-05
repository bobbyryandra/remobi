<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama',
    'tipe',
    'tgl_mulai',
    'tgl_selesai',
    'anggaran',
    'target_leads',
    'leads_terkumpul',
    'leads_deal',
    'status',
    'deskripsi',
])]
class CrmCampaign extends Model
{
    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
        ];
    }
}
