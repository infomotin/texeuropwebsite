<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorUpload extends Model
{
    protected $fillable = [
        'ip', 'user_agent', 'filename', 'original_name',
        'file_size', 'file_type', 'file_path', 'session_id',
    ];
}
