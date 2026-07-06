<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoGallery extends Model
{
    protected $fillable = ['title', 'video_url', 'thumbnail_path', 'category', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
