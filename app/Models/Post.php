<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Traits\Translatable;

class Post extends Model
{
    use Translatable;

    public array $translatable = ['title', 'content'];

    protected $fillable = ['title', 'slug', 'content', 'image', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function bans(): MorphMany
    {
        return $this->morphMany(BanLog::class, 'banable');
    }

    public function isBanned(): bool
    {
        return $this->bans()->active()->exists();
    }
}
