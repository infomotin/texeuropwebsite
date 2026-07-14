<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadLog extends Model
{
    protected $fillable = [
        'ip', 'user_agent', 'filename', 'file_size',
        'file_path', 'download_type',
    ];
}
