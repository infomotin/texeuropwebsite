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
