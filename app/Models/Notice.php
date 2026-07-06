<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    protected $fillable = ['title', 'content', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
