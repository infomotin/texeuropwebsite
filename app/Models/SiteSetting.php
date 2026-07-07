<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'type'];

    public static function get(string $key, $default = null)
    {
        if (!Schema::hasTable('site_settings')) {
            return $default;
        }
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set(string $key, $value, string $group = 'general', string $type = 'text')
    {
        return static::updateOrCreate(['key' => $key], [
            'value' => $value,
            'group' => $group,
            'type' => $type,
        ]);
    }

    public static function getColors(): array
    {
        return [
            'primary' => static::get('color_primary', '#003849'),
            'accent' => static::get('color_accent', '#107eb6'),
            'accent_hover' => static::get('color_accent_hover', '#0d6a9a'),
            'accent_light' => static::get('color_accent_light', '#e8f4f8'),
            'dark' => static::get('color_dark', '#1a1a2e'),
            'dark_alt' => static::get('color_dark_alt', '#16213e'),
            'text_main' => static::get('color_text_main', '#2d3748'),
            'text_muted' => static::get('color_text_muted', '#6b7a8d'),
            'gold' => static::get('color_gold', '#c8a951'),
        ];
    }
}
