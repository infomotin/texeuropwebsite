<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveDataPlan extends Model
{
    protected $fillable = [
        'platform',
        'title',
        'post_content',
        'scheduled_at',
        'media_url',
        'status',
        'response_log',
        'custom_fields'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'custom_fields' => 'array',
    ];
}
