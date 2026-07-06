<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageGallery extends Model
{
    protected $fillable = ['title', 'image_path', 'category', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
