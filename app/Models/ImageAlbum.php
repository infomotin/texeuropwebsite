<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ImageAlbum extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'cover_image', 'status', 'sort_order'];

    protected static function booted(): void
    {
        static::creating(function (ImageAlbum $album) {
            if (empty($album->slug)) {
                $album->slug = Str::slug($album->title);
            }
        });

        static::updating(function (ImageAlbum $album) {
            if (empty($album->slug)) {
                $album->slug = Str::slug($album->title);
            }
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(AlbumImage::class, 'album_id')->orderBy('sort_order');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover_image) return null;
        if (Str::startsWith($this->cover_image, 'http')) {
            return $this->cover_image;
        }
        return asset('storage/' . $this->cover_image);
    }
}
