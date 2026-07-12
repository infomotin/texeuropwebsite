<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppMaterial extends Model
{
    protected $fillable = [
        'passport_id', 'supplier_id', 'material_type', 'material_name',
        'origin_country', 'chemical_name', 'chemical_origin_country',
        'certificate_file', 'certificate_name', 'percentage', 'notes'
    ];

    public function passport()
    {
        return $this->belongsTo(DppPassport::class, 'passport_id');
    }

    public function supplier()
    {
        return $this->belongsTo(DppSupplier::class, 'supplier_id');
    }
}