<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppPassport extends Model
{
    protected $fillable = [
        'passport_uid', 'buyer_id', 'product_id',
        'carbon_footprint', 'water_footprint',
        'recycling_instructions', 'eu_representative', 'status'
    ];

    protected $casts = [
        'carbon_footprint' => 'float',
        'water_footprint' => 'float',
    ];

    public function buyer()
    {
        return $this->belongsTo(DppBuyer::class);
    }

    public function product()
    {
        return $this->belongsTo(DppProduct::class);
    }

    public function materials()
    {
        return $this->hasMany(DppMaterial::class, 'passport_id');
    }

    public function certifications()
    {
        return $this->hasMany(DppCertification::class, 'passport_id');
    }
}