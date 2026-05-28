<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = [
        'target',
        'type',
        'title',
        'message',
        'extra_data',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'extra_data' => 'array',
        'read_at' => 'datetime'
    ];
}
