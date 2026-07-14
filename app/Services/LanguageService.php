<?php

namespace App\Services;

use App\Models\TranslationLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class LanguageService
{
    protected array $locales = ['en', 'ru', 'de', 'fr', 'it'];

    protected function log(string $locale, string $key, ?string $oldValue, ?string $newValue, string $action): void
    {
        [$modelType, $modelId, $field] = TranslationLog::parseKey($key);

        TranslationLog::create([
            'locale' => $locale,
            'translation_key' => $key,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'field' => $field,
            'action' => $action,
            'user_id' => auth()->id(),
        ]);
    }

    public function getLocales(): array
    {
        return $this->locales;
    }

    public function getKeys(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        $path = $this->getPath($locale);
        if (!File::exists($path)) {
            return [];
        }
        return json_decode(File::get($path), true) ?? [];
    }

    public function getKey(string $key, ?string $locale = null): ?string
    {
        $keys = $this->getKeys($locale);
        return $keys[$key] ?? null;
    }

    public function updateKey(string $key, string $value, ?string $locale = null, ?string $action = null): void
    {
        $locale = $locale ?? app()->getLocale();
        $keys = $this->getKeys($locale);
        $oldValue = $keys[$key] ?? null;
        $keys[$key] = $value;
        $this->saveKeys($locale, $keys);

        $this->log($locale, $key, $oldValue, $value, $action ?? ($oldValue === null ? 'created' : 'updated'));
    }

    public function updateKeyForAllLocales(string $key, array $values): void
    {
        foreach ($this->locales as $locale) {
            $keys = $this->getKeys($locale);
            $oldValue = $keys[$key] ?? null;
            $newValue = $values[$locale] ?? $values['en'] ?? $key;
            $keys[$key] = $newValue;
            $this->saveKeys($locale, $keys);
            $this->log($locale, $key, $oldValue, $newValue, 'bulk_updated');
        }
    }

    public function deleteKey(string $key): void
    {
        foreach ($this->locales as $locale) {
            $keys = $this->getKeys($locale);
            $oldValue = $keys[$key] ?? null;
            unset($keys[$key]);
            $this->saveKeys($locale, $keys);
            $this->log($locale, $key, $oldValue, null, 'deleted');
        }
    }

    public function syncModel(string $modelClass, $model, ?array $locales = null): void
    {
        $locales = $locales ?? $this->locales;
        $prefix = $this->getModelPrefix($modelClass);

        $translatable = $model->translatable ?? ['title', 'content', 'description'];

        foreach ($translatable as $field) {
            if (!empty($model->$field)) {
                $key = "{$prefix}.{$model->id}.{$field}";
                $this->updateKey($key, $model->$field, 'en', 'synced');

                foreach (array_diff($locales, ['en']) as $locale) {
                    $existing = $this->getKey($key, $locale);
                    if ($existing === null || $existing === '') {
                        $this->updateKey($key, $model->$field, $locale, 'synced');
                    }
                }
            }
        }

        Cache::forget("lang_keys_{$modelClass}");
    }

    public function removeModelKeys(string $modelClass, $model): void
    {
        $prefix = $this->getModelPrefix($modelClass);
        $translatable = $model->translatable ?? ['title', 'content', 'description'];

        foreach ($this->locales as $locale) {
            $keys = $this->getKeys($locale);
            foreach ($translatable as $field) {
                $key = "{$prefix}.{$model->id}.{$field}";
                unset($keys[$key]);
            }
            $this->saveKeys($locale, $keys);
        }

        Cache::forget("lang_keys_{$modelClass}");
    }

    public function bulkUpdate(array $translations): void
    {
        foreach ($translations as $locale => $keys) {
            $existing = $this->getKeys($locale);
            foreach ($keys as $key => $value) {
                $oldValue = $existing[$key] ?? null;
                $existing[$key] = $value;
                if ($oldValue !== $value) {
                    $this->log($locale, $key, $oldValue, $value, 'bulk_updated');
                }
            }
            $this->saveKeys($locale, $existing);
        }
    }

    public function searchKeys(string $query, ?string $locale = null): array
    {
        $keys = $this->getKeys($locale);
        if (empty($query)) {
            return $keys;
        }
        return array_filter($keys, function ($value, $key) use ($query) {
            return stripos($key, $query) !== false || stripos($value, $query) !== false;
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function getMissingKeys(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        if ($locale === 'en') {
            return [];
        }

        $enKeys = $this->getKeys('en');
        $localeKeys = $this->getKeys($locale);

        $missing = [];
        foreach ($enKeys as $key => $value) {
            if (!isset($localeKeys[$key]) || $localeKeys[$key] === '') {
                $missing[$key] = $value;
            }
        }

        return $missing;
    }

    public function scanAll(): array
    {
        $synced = [];
        $models = [
            \App\Models\Post::class => ['title', 'content'],
            \App\Models\Page::class => ['title', 'content'],
            \App\Models\Product::class => ['name', 'description'],
            \App\Models\ProductCategory::class => ['name', 'description'],
            \App\Models\JobCircular::class => ['title', 'description', 'requirements'],
            \App\Models\Notice::class => ['title', 'content'],
            \App\Models\Slider::class => ['title'],
            \App\Models\ContentBlock::class => ['title', 'content', 'subtitle'],
        ];

        foreach ($models as $modelClass => $translatable) {
            $records = $modelClass::all();
            foreach ($records as $model) {
                $model->translatable = $translatable;
                $prefix = $this->getModelPrefix($modelClass);
                foreach ($translatable as $field) {
                    if (!empty($model->$field)) {
                        $key = "{$prefix}.{$model->id}.{$field}";
                        $this->updateKey($key, $model->$field, 'en', 'scanned');
                        foreach (array_diff($this->locales, ['en']) as $locale) {
                            $existing = $this->getKey($key, $locale);
                            if ($existing === null || $existing === '') {
                                $this->updateKey($key, '', $locale, 'scanned');
                            }
                        }
                        $synced[] = $key;
                    }
                }
            }
        }

        // Sync menus: each menu item title becomes a key
        $menus = \App\Models\Menu::all();
        foreach ($menus as $menu) {
            $prefix = $this->getModelPrefix(\App\Models\Menu::class);
            if (!empty($menu->items) && is_array($menu->items)) {
                $this->syncMenuItems($menu->items, $prefix, $menu->id, $synced);
            }
        }

        return $synced;
    }

    public function fillMissingFromEnglish(): int
    {
        $filled = 0;
        $enKeys = $this->getKeys('en');

        foreach (array_diff($this->locales, ['en']) as $locale) {
            $localeKeys = $this->getKeys($locale);
            foreach ($enKeys as $key => $enValue) {
                if ((!isset($localeKeys[$key]) || $localeKeys[$key] === '') && !empty($enValue)) {
                    $localeKeys[$key] = $enValue;
                    $this->log($locale, $key, null, $enValue, 'filled');
                    $filled++;
                }
            }
            $this->saveKeys($locale, $localeKeys);
        }

        return $filled;
    }

    protected function syncMenuItems(array $items, string $prefix, int $menuId, array &$synced, int $depth = 0): void
    {
        foreach ($items as $index => $item) {
            if (!empty($item['title'])) {
                $key = "{$prefix}.{$menuId}.item_{$index}.title";
                $this->updateKey($key, $item['title'], 'en', 'scanned');
                foreach (array_diff($this->locales, ['en']) as $locale) {
                    $existing = $this->getKey($key, $locale);
                    if ($existing === null || $existing === '') {
                        $this->updateKey($key, '', $locale, 'scanned');
                    }
                }
                $synced[] = $key;
            }
            if (!empty($item['children']) && is_array($item['children'])) {
                $this->syncMenuItems($item['children'], $prefix, $menuId, $synced, $depth + 1);
            }
        }
    }

    public function getModelPrefix(string $modelClass): string
    {
        $map = [
            'App\Models\Post' => 'content.post',
            'App\Models\Page' => 'content.page',
            'App\Models\Menu' => 'content.menu',
            'App\Models\Product' => 'content.product',
            'App\Models\ProductCategory' => 'content.product_category',
            'App\Models\JobCircular' => 'content.job_circular',
            'App\Models\Notice' => 'content.notice',
            'App\Models\Slider' => 'content.slider',
            'App\Models\ContentBlock' => 'content.content_block',
            'App\Models\DigitalProductPassport' => 'content.digital_product_passport',
        ];

        return $map[$modelClass] ?? 'content.' . class_basename($modelClass);
    }

    protected function getPath(string $locale): string
    {
        return lang_path("{$locale}.json");
    }

    protected function saveKeys(string $locale, array $keys): void
    {
        $path = $this->getPath($locale);

        $json = json_encode($keys, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        File::put($path, $json);

        if (function_exists('opcache_invalidate')) {
            opcache_invalidate($path);
        }
    }
}
