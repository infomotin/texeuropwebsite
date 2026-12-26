<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ImageOptimizer
{
    private int $maxWidth;
    private int $maxHeight;
    private int $quality;
    private bool $convertToWebp;
    private bool $keepOriginal;
    private bool $enabled;

    public function __construct()
    {
        $this->enabled = SiteSetting::get('optimization_enabled', '1') === '1';
        $this->maxWidth = (int) SiteSetting::get('optimization_max_width', '1920');
        $this->maxHeight = (int) SiteSetting::get('optimization_max_height', '1920');
        $this->quality = (int) SiteSetting::get('optimization_quality', '80');
        $this->convertToWebp = SiteSetting::get('optimization_convert_webp', '1') === '1';
        $this->keepOriginal = SiteSetting::get('optimization_keep_original', '0') === '1';
    }

    public function optimize(string $filePath): void
    {
        if (!$this->enabled || !file_exists($filePath)) {
            return;
        }

        $info = pathinfo($filePath);
        $ext = strtolower($info['extension'] ?? '');

        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return;
        }

        [$width, $height, $type] = @getimagesize($filePath);
        if (!$width || !$height) {
            return;
        }

        $needsResize = $width > $this->maxWidth || $height > $this->maxHeight;
        $image = $this->createImage($filePath, $type);
        if (!$image) {
            return;
        }

        // Preserve transparency for PNG and WebP (including palette PNGs)
        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            if (!imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        // Save original as .original if keepOriginal is enabled
        if ($this->keepOriginal && $needsResize) {
            $originalPath = $info['dirname'] . '/' . $info['filename'] . '.original.' . $ext;
            if (!file_exists($originalPath)) {
                copy($filePath, $originalPath);
            }
        }

        // Resize if needed
        if ($needsResize) {
            $newWidth = $width;
            $newHeight = $height;
            if ($width > $this->maxWidth) {
                $ratio = $this->maxWidth / $width;
                $newWidth = $this->maxWidth;
                $newHeight = (int) round($height * $ratio);
            }
            if ($newHeight > $this->maxHeight) {
                $ratio = $this->maxHeight / $newHeight;
                $newHeight = $this->maxHeight;
                $newWidth = (int) round($newWidth * $ratio);
            }
            $resampled = imagecreatetruecolor($newWidth, $newHeight);
            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($resampled, false);
                imagesavealpha($resampled, true);
                $transparent = imagecolorallocatealpha($resampled, 255, 255, 255, 127);
                imagefilledrectangle($resampled, 0, 0, $newWidth, $newHeight, $transparent);
            }
            imagecopyresampled($resampled, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resampled;
        }

        // Save optimized version (overwrite original)
        $this->saveImage($image, $filePath, $type, $ext);

        // Generate WebP version alongside
        if ($this->convertToWebp && function_exists('imagewebp')) {
            $webpPath = $info['dirname'] . '/' . $info['filename'] . '.webp';
            if (!imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }
            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagewebp($image, $webpPath, $this->quality);
        }

        imagedestroy($image);
    }

    public function optimizeFromUpload(UploadedFile $file, string $storagePath, string $disk = 'public'): string
    {
        $storedPath = $file->store($storagePath, $disk);
        $fullPath = Storage::disk($disk)->path($storedPath);
        $this->optimize($fullPath);
        return $storedPath;
    }

    private function createImage(string $filePath, int $type): ?\GdImage
    {
        return match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($filePath),
            IMAGETYPE_PNG => @imagecreatefrompng($filePath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($filePath),
            default => null,
        };
    }

    private function saveImage(\GdImage $image, string $filePath, int $type, string $ext): void
    {
        $info = pathinfo($filePath);
        $dir = $info['dirname'];
        $filename = $info['filename'];

        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($image, $filePath, $this->quality);
                break;
            case IMAGETYPE_PNG:
                $pngQuality = (int) round(9 - ($this->quality / 100) * 9);
                imagepng($image, $filePath, $pngQuality);
                break;
            case IMAGETYPE_WEBP:
                imagewebp($image, $filePath, $this->quality);
                break;
        }
    }
}
