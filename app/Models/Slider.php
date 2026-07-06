<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = ['title', 'image', 'link', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
