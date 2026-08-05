<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama',
    'telepon',
    'email',
    'perusahaan',
    'sumber',
    'status',
    'kebutuhan',
    'estimasi_nilai',
    'created_by',
])]
class CrmLead extends Model
{
    public function followups(): HasMany
    {
        return $this->hasMany(CrmFollowup::class, 'lead_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
