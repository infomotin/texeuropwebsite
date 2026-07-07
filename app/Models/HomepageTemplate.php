<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageTemplate extends Model
{
    protected $fillable = ['name', 'description', 'sections_config', 'is_active'];

    protected $casts = [
        'sections_config' => 'array',
        'is_active' => 'boolean',
    ];

    public function activate()
    {
        static::where('is_active', true)->update(['is_active' => false]);
        $this->update(['is_active' => true]);
    }
}
