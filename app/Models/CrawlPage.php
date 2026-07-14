<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrawlPage extends Model
{
    protected $fillable = [
        'crawl_job_id', 'url', 'title', 'content',
        'http_status', 'downloaded_files',
    ];

    protected $casts = [
        'downloaded_files' => 'array',
    ];

    public function job(): BelongsTo
    {
        return $this->belongsTo(CrawlJob::class, 'crawl_job_id');
    }
}
