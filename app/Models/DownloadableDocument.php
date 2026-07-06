<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadableDocument extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'file_path', 'file_type', 'category', 'icon', 'cover_image', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
