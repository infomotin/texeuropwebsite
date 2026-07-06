<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderBanner extends Model
{
    protected $fillable = ['title', 'content', 'link', 'image', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
