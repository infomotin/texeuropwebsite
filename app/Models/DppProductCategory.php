<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppProductCategory extends Model
{
    protected $fillable = ['name', 'slug'];

    public function subcategories()
    {
        return $this->hasMany(DppProductSubcategory::class, 'category_id');
    }
}