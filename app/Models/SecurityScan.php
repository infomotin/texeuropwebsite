<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityScan extends Model
{
    protected $fillable = [
        'scan_type', 'status', 'result', 'score',
        'issues_found', 'summary', 'started_at', 'completed_at',
    ];

    protected $casts = [
        'result' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
