<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'notification_id',
    'channel_id',
    'recipient',
    'subject',
    'body',
    'status',
    'sent_at',
    'error_message',
])]
class NotificationLog extends Model
{
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function channel()
    {
        return $this->belongsTo(NotificationChannel::class, 'channel_id');
    }
}
