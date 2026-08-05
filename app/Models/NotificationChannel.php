<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'name',
    'slug',
    'config',
    'is_active',
])]
class NotificationChannel extends Model
{
    protected function casts(): array
    {
        return [
            'config' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function templates()
    {
        return $this->hasMany(NotificationTemplate::class, 'channel_id');
    }
}
