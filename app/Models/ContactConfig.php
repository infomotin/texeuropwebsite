<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactConfig extends Model
{
    protected $fillable = ['title', 'address', 'phone', 'email', 'map_iframe', 'social_links', 'custom_fields'];

    protected $casts = [
        'social_links' => 'array',
        'custom_fields' => 'array',
    ];
}
