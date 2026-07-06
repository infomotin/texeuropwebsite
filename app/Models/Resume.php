<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resume extends Model
{
    protected $fillable = [
        'job_circular_id',
        'applicant_name',
        'applicant_email',
        'resume_file',
        'cover_letter',
        'status'
    ];

    public function jobCircular(): BelongsTo
    {
        return $this->belongsTo(JobCircular::class);
    }
}
