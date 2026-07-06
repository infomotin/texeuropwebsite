<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AlbumImage extends Model
{
    protected $fillable = ['album_id', 'image_path', 'title', 'alt_text', 'sort_order'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(ImageAlbum::class, 'album_id');
    }

    public function getUrlAttribute(): string
    {
        if (Str::startsWith($this->image_path, 'http')) {
            return $this->image_path;
        }
        return asset('storage/' . $this->image_path);
    }
}
