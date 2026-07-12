<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;

class ContentBlock extends Model
{
    use Translatable;

    protected $fillable = ['group', 'key', 'title', 'content', 'subtitle', 'icon', 'image', 'url', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public array $translatable = ['title', 'content', 'subtitle'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function trans(string $field): string
    {
        if (!in_array($field, $this->translatable)) {
            return $this->$field ?? '';
        }
        $key = 'content.content_block.' . $this->id . '.' . $field;
        $translated = __($key);
        return ($translated !== $key && $translated !== '') ? $translated : ($this->$field ?? '');
    }
}
