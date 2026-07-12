<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Traits\Translatable;

class Page extends Model
{
    use Translatable;

    public array $translatable = ['title'];

    protected $fillable = ['title', 'slug', 'content_layout', 'status', 'custom_fields', 'selected_layout', 'template', 'meta_description', 'featured_image'];

    protected $casts = [
        'content_layout' => 'array',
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
