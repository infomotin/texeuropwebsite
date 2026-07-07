<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AwardCertification extends Model
{
    protected $fillable = ['name', 'logo', 'description', 'extranet_link', 'sort_order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) return null;
        if (Str::startsWith($this->logo, 'http')) {
            return $this->logo;
        }
        return asset('storage/' . $this->logo);
    }
}
