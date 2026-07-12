<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppSupplier extends Model
{
    protected $fillable = [
        'type', 'name', 'factory_location', 'origin_country',
        'contact_person', 'contact_email', 'website', 'certificate_file', 'certificate_name'
    ];

    public function materials()
    {
        return $this->hasMany(DppMaterial::class, 'supplier_id');
    }
}