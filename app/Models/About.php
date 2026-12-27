<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'overview',
        'stats',
        'commitments',
        'mission_vision',
        'why_choose_us',
        'closing_cta',
        'status',
    ];

    protected $casts = [
        'overview' => 'array',
        'stats' => 'array',
        'commitments' => 'array',
        'mission_vision' => 'array',
        'why_choose_us' => 'array',
        'closing_cta' => 'array',
    ];
}
