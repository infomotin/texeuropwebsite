<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Translatable;

class ProductCategory extends Model
{
    use Translatable;

    public array $translatable = ['name', 'description'];

    protected $fillable = ['name', 'slug', 'description', 'image', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
