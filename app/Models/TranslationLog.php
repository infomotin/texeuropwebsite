<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TranslationLog extends Model
{
    protected $fillable = [
        'locale',
        'translation_key',
        'old_value',
        'new_value',
        'model_type',
        'model_id',
        'field',
        'action',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForModel($query, string $modelType, int $modelId)
    {
        return $query->where('model_type', $modelType)->where('model_id', $modelId);
    }

    public function scopeRecent($query, int $limit = 50)
    {
        return $query->latest()->limit($limit);
    }

    public static function parseKey(string $key): array
    {
        $modelType = null;
        $modelId = null;
        $field = null;

        if (preg_match('/^content\.(\w+)\.(\d+)\.(\w+)$/', $key, $m)) {
            $map = [
                'post' => 'App\Models\Post',
                'page' => 'App\Models\Page',
                'product' => 'App\Models\Product',
                'product_category' => 'App\Models\ProductCategory',
                'job_circular' => 'App\Models\JobCircular',
                'notice' => 'App\Models\Notice',
                'slider' => 'App\Models\Slider',
                'content_block' => 'App\Models\ContentBlock',
                'digital_product_passport' => 'App\Models\DigitalProductPassport',
                'menu' => 'App\Models\Menu',
            ];
            $modelType = $map[$m[1]] ?? null;
            $modelId = (int) $m[2];
            $field = $m[3];
        }

        return [$modelType, $modelId, $field];
    }

    public static function getModelStats(): array
    {
        $prefixes = [
            'content.post' => 'Posts',
            'content.page' => 'Pages',
            'content.product' => 'Products',
            'content.product_category' => 'Product Categories',
            'content.job_circular' => 'Job Circulars',
            'content.notice' => 'Notices',
            'content.slider' => 'Sliders',
            'content.content_block' => 'Content Blocks',
            'content.menu' => 'Menus',
        ];

        $enKeys = [];
        $path = lang_path('en.json');
        if (file_exists($path)) {
            $enKeys = json_decode(file_get_contents($path), true) ?? [];
        }

        $stats = [];
        foreach ($prefixes as $prefix => $label) {
            $keys = array_filter(array_keys($enKeys), fn($k) => str_starts_with($k, $prefix . '.'));
            $stats[] = [
                'label' => $label,
                'prefix' => $prefix,
                'total' => count($keys),
                'keys' => $keys,
            ];
        }

        return $stats;
    }
}
