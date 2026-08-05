<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'channel_id',
    'name',
    'subject',
    'body',
    'variables',
])]
class NotificationTemplate extends Model
{
    protected function casts(): array
    {
        return [
            'variables' => 'array',
        ];
    }

    public function channel()
    {
        return $this->belongsTo(NotificationChannel::class, 'channel_id');
    }
}
