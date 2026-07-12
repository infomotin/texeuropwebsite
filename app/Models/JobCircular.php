<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Translatable;

class JobCircular extends Model
{
    use Translatable;

    public array $translatable = ['title', 'description', 'requirements'];

    protected $fillable = ['title', 'description', 'requirements', 'salary_range', 'deadline', 'status', 'custom_fields'];

    protected $casts = [
        'deadline' => 'date',
        'custom_fields' => 'array',
    ];

    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }
}
