<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Client extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'long_description', 'logo', 'website_url', 'url_link', 'industry', 'location', 'partnership_since', 'sort_order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
        'partnership_since' => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($client) {
            if (!$client->slug) {
                $client->slug = Str::slug($client->name);
            }
        });

        static::updating(function ($client) {
            if ($client->isDirty('name') && !$client->isDirty('slug')) {
                $client->slug = Str::slug($client->name);
            }
        });
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) return null;
        if (Str::startsWith($this->logo, 'http')) {
            return $this->logo;
        }
        return asset('storage/' . $this->logo);
    }
}
