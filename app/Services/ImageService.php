<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class ImageService
{
    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Safely read file content - Windows/Laragon compatible.
     */
    private function getFileContent($file): string
    {
        if ($file instanceof UploadedFile) {
            if (!$file->isValid()) {
                throw new \InvalidArgumentException(
                    'Uploaded file is not valid. Error code: ' . $file->getError()
                );
            }
            $pathname = $file->getPathname();
            if (!file_exists($pathname)) {
                throw new \InvalidArgumentException(
                    'Temp file not found: ' . $pathname
                );
            }
            $content = file_get_contents($pathname);
            if ($content === false || empty($content)) {
                throw new \InvalidArgumentException(
                    'Could not read file content from: ' . $pathname
                );
            }
            return $content;
        }

        if (is_string($file) && file_exists($file)) {
            return file_get_contents($file);
        }

        if (is_resource($file)) {
            return stream_get_contents($file);
        }

        throw new \InvalidArgumentException(
            'Invalid file input. Received type: ' . gettype($file)
        );
    }

    /**
     * Store an image with compression (converts to WebP).
     */
    public function storeImage($file, string $directory, int $width = 800, int $quality = 75): string
    {
        try {
            $fileContent = $this->getFileContent($file);
            $filename = date('YmdHis') . '_' . uniqid() . '.webp';

            $encoded = $this->imageManager->decode($fileContent)
                ->scaleDown(width: $width)
                ->encodeUsingFormat(Format::WEBP, quality: $quality);

            $path = trim($directory, '/') . '/' . $filename;
            Storage::disk('public')->put($path, (string) $encoded);

            return $path;
        } catch (\Throwable $e) {
            Log::error('ImageService::storeImage failed', [
                'error'     => $e->getMessage(),
                'directory' => $directory,
                'file_info' => $file instanceof UploadedFile ? [
                    'name'     => $file->getClientOriginalName(),
                    'mime'     => $file->getMimeType(),
                    'size'     => $file->getSize(),
                    'pathname' => $file->getPathname(),
                    'is_valid' => $file->isValid(),
                ] : gettype($file),
            ]);
            throw $e;
        }
    }

    /**
     * Update an image (store new first, then delete old only on success).
     */
    public function updateImage(
        $newFile,
        string $directory,
        ?string $oldImagePath = null,
        int $width = 800,
        int $quality = 75
    ): string {
        $newPath = $this->storeImage($newFile, $directory, $width, $quality);

        if ($oldImagePath && $oldImagePath !== $newPath) {
            $this->deleteImage($oldImagePath);
        }

        return $newPath;
    }

    /**
     * Delete an image.
     */
    public function deleteImage(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return true;
        }
        return false;
    }

    /**
     * Get image URL.
     */
    public function getImageUrl(?string $path): ?string
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }
        return null;
    }
}
