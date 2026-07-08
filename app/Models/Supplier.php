<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'description',
        'logo',
        'location',
        'capacity',
        'certifications',
        'product_categories',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'certifications' => 'array',
        'product_categories' => 'array',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) {
            return null;
        }
        if (Str::startsWith($this->logo, 'http')) {
            return $this->logo;
        }
        return asset('storage/' . $this->logo);
    }
}
