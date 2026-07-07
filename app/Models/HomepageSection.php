<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = ['key', 'title', 'sort_order', 'is_active', 'bg_type', 'padding_top', 'padding_bottom', 'config'];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'array',
    ];
}
