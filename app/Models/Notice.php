<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;

class Notice extends Model
{
    use Translatable;

    public array $translatable = ['title', 'content'];

    protected $fillable = ['title', 'content', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];
}
