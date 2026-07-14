<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedIp extends Model
{
    protected $fillable = [
        'ip_address', 'country_code', 'block_type',
        'reason', 'is_active', 'hits', 'last_hit_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_hit_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public static function isBlocked(string $ip, ?string $countryCode = null): bool
    {
        $query = static::where('is_active', true);

        $query->where(function ($q) use ($ip, $countryCode) {
            $q->where('block_type', 'ip')->where('ip_address', $ip);
            if ($countryCode) {
                $q->orWhere('block_type', 'country')->where('country_code', $countryCode);
            }
        });

        return $query->exists();
    }
}
