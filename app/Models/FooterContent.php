<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterContent extends Model
{
    protected $fillable = ['title', 'content_json', 'status', 'custom_fields'];

    protected $casts = [
        'content_json' => 'array',
        'custom_fields' => 'array',
    ];
}
