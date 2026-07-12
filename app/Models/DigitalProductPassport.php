<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Translatable;

class DigitalProductPassport extends Model
{
    use Translatable;

    public array $translatable = ['recycling_instructions', 'eu_representative'];

    protected $fillable = [
        'product_id',
        'passport_uid',
        'material_composition',
        'production_steps',
        'carbon_footprint',
        'water_footprint',
        'recycling_instructions',
        'eu_representative',
        'certifications',
        'status',
    ];

    protected $casts = [
        'material_composition' => 'array',
        'production_steps' => 'array',
        'certifications' => 'array',
        'carbon_footprint' => 'float',
        'water_footprint' => 'float',
    ];

    /**
     * Get the product linked to this passport.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
