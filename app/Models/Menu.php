<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'slug', 'location', 'items'];

    protected $casts = [
        'items' => 'array',
    ];
}
