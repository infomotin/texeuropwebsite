<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactoryTour extends Model
{
    protected $fillable = [
        'overview',
        'stats',
        'journey',
        'gallery',
        'equipment',
        'safety',
        'closing_cta',
        'status',
    ];

    protected $casts = [
        'overview' => 'array',
        'stats' => 'array',
        'journey' => 'array',
        'gallery' => 'array',
        'equipment' => 'array',
        'safety' => 'array',
        'closing_cta' => 'array',
    ];
}
