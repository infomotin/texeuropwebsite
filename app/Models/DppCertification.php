<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppCertification extends Model
{
    protected $fillable = [
        'passport_id', 'certificate_name', 'issuing_body',
        'certificate_file', 'valid_until'
    ];

    protected $casts = [
        'valid_until' => 'date',
    ];

    public function passport()
    {
        return $this->belongsTo(DppPassport::class, 'passport_id');
    }
}