<?php

if (!function_exists('__t')) {
    function __t(?string $key, string $fallback = ''): string
    {
        if ($key === null) {
            return $fallback;
        }
        $translated = __($key);
        return ($translated !== '' && $translated !== $key) ? $translated : $fallback;
    }
}

if (!function_exists('optimizeUploadedImage')) {
    function optimizeUploadedImage(\Illuminate\Http\UploadedFile $file, string $storagePath, string $disk = 'public'): string
    {
        $storedPath = $file->store($storagePath, $disk);
        $optimizer = app(\App\Services\ImageOptimizer::class);
        $fullPath = \Illuminate\Support\Facades\Storage::disk($disk)->path($storedPath);
        $optimizer->optimize($fullPath);
        return $storedPath;
    }
}

if (!function_exists('cb')) {
    function cb(string $key, string $field = 'title', string $fallback = ''): string
    {
        static $cache = [];
        if (!isset($cache[$key])) {
            $cache[$key] = \App\Models\ContentBlock::where('key', $key)->first();
        }
        $block = $cache[$key];
        if (!$block) return $fallback;
        if (in_array($field, $block->translatable)) {
            return $block->trans($field) ?: $fallback;
        }
        return $block->$field ?? $fallback;
    }
}

if (!function_exists('cbGroup')) {
    function cbGroup(string $group): \Illuminate\Support\Collection
    {
        static $cache = [];
        if (!isset($cache[$group])) {
            $items = \App\Models\ContentBlock::where('group', $group)->where('is_active', true)->orderBy('sort_order')->get();
            $cache[$group] = $items->map(function ($item) {
                $item->title = $item->trans('title');
                $item->content = $item->trans('content');
                $item->subtitle = $item->trans('subtitle');
                return $item;
            });
        }
        return $cache[$group];
    }
}

if (!function_exists('cbFirst')) {
    function cbFirst(string $group): ?\App\Models\ContentBlock
    {
        static $cache = [];
        if (!isset($cache[$group])) {
            $item = \App\Models\ContentBlock::where('group', $group)->where('is_active', true)->orderBy('sort_order')->first();
            if ($item) {
                $item->title = $item->trans('title');
                $item->content = $item->trans('content');
                $item->subtitle = $item->trans('subtitle');
            }
            $cache[$group] = $item;
        }
        return $cache[$group];
    }
}

if (!function_exists('site_image')) {
    /**
     * Resolve an image path to a valid URL, falling back to no_image.jpg
     * when the path is empty or the file is missing on the server.
     */
    function site_image(?string $path, string $fallback = 'images/frontend/no_image.jpg'): string
    {
        $fallbackUrl = asset($fallback);

        if ($path === null || trim($path) === '') {
            return $fallbackUrl;
        }

        $path = trim($path);

        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            $appUrl = rtrim(url('/'), '/');
            if (!\Illuminate\Support\Str::startsWith($path, $appUrl)) {
                return $path;
            }
            $path = ltrim(substr($path, strlen($appUrl)), '/');
        }

        $relativePath = ltrim($path, '/');

        if (is_file(public_path($relativePath))) {
            return asset($relativePath);
        }

        $storageRelative = ltrim(preg_replace('#^storage/#', '', $relativePath), '/');
        if ($storageRelative !== '' && is_file(public_path('storage/' . $storageRelative))) {
            return asset('storage/' . $storageRelative);
        }

        return $fallbackUrl;
    }
}
