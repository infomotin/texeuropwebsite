<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFieldDefinition extends Model
{
    protected $fillable = [
        'module',
        'field_name',
        'field_label',
        'field_type',
        'options',
        'validation_rules',
        'order'
    ];

    /**
     * Get options parsed as an array (if select type)
     */
    public function getOptionsArrayAttribute(): array
    {
        if (empty($this->options)) {
            return [];
        }

        // Split by newline or comma
        return array_map('trim', preg_split('/[\n,]+/', $this->options));
    }
}
