<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppProduct extends Model
{
    protected $fillable = ['category_id', 'subcategory_id', 'name', 'sku', 'description', 'product_image', 'order_no', 'style'];

    public function category()
    {
        return $this->belongsTo(DppProductCategory::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(DppProductSubcategory::class, 'subcategory_id');
    }

    public function passport()
    {
        return $this->hasOne(DppPassport::class, 'product_id');
    }
}