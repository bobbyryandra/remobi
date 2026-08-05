<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'lead_id',
    'tipe',
    'catatan',
    'hasil',
    'tgl_followup',
    'tgl_followup_berikutnya',
    'followed_by',
])]
class CrmFollowup extends Model
{
    protected function casts(): array
    {
        return [
            'tgl_followup' => 'date',
            'tgl_followup_berikutnya' => 'date',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(CrmLead::class, 'lead_id');
    }

    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'followed_by');
    }
}
