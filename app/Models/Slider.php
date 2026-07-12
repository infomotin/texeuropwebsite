<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;

class Slider extends Model
{
    use Translatable;

    public array $translatable = ['title'];

    protected $fillable = ['title', 'image', 'link', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
