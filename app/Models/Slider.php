<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;

class Slider extends Model
{
    use Translatable;

    public array $translatable = ['title', 'subtitle', 'description', 'button_text'];

    protected $fillable = ['title', 'subtitle', 'description', 'button_text', 'image', 'link', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
