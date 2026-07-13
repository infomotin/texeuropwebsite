<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AwardCertification extends Model
{
    protected $fillable = [
        'name', 'logo', 'description', 'extranet_link', 'sort_order', 'status', 'custom_fields',
        'long_description', 'key_highlights', 'requirements', 'benefits', 'issuing_body',
        'validity_period', 'expiry_date',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'key_highlights' => 'array',
        'requirements' => 'array',
        'benefits' => 'array',
        'expiry_date' => 'date',
    ];

    public function setKeyHighlightsAttribute($value)
    {
        $this->attributes['key_highlights'] = is_array($value) ? json_encode($value) : json_encode(array_filter(array_map('trim', explode("\n", str_replace("\r\n", "\n", $value)))));
    }

    public function setRequirementsAttribute($value)
    {
        $this->attributes['requirements'] = is_array($value) ? json_encode($value) : json_encode(array_filter(array_map('trim', explode("\n", str_replace("\r\n", "\n", $value)))));
    }

    public function setBenefitsAttribute($value)
    {
        $this->attributes['benefits'] = is_array($value) ? json_encode($value) : json_encode(array_filter(array_map('trim', explode("\n", str_replace("\r\n", "\n", $value)))));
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
