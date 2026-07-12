<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Translatable;

class Product extends Model
{
    use Translatable;

    public array $translatable = ['name', 'description'];

    protected $fillable = ['product_category_id', 'name', 'slug', 'description', 'image', 'sku', 'fabric_type', 'moq', 'lead_time', 'order', 'status', 'custom_fields'];

    protected $casts = [
        'custom_fields' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
