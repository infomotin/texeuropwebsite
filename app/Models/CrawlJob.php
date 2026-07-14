<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CrawlJob extends Model
{
    protected $fillable = [
        'target_url', 'status', 'max_pages', 'download_images', 'download_files',
        'pages_crawled', 'images_downloaded', 'files_downloaded',
        'storage_path', 'total_size', 'error_message',
        'started_at', 'completed_at',
        'auth_login_url', 'auth_username', 'auth_password',
    ];

    protected $casts = [
        'download_images' => 'boolean',
        'download_files' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function getImageFilesAttribute(): array
    {
        $files = [];
        foreach ($this->pages as $page) {
            if ($page->downloaded_files) {
                foreach ($page->downloaded_files as $f) {
                    $files[] = $f;
                }
            }
        }
        return $files;
    }

    public function pages(): HasMany
    {
        return $this->hasMany(CrawlPage::class);
    }
}
