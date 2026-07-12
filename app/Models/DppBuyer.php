<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppBuyer extends Model
{
    protected $fillable = ['name', 'company', 'email', 'country'];

    public function passports()
    {
        return $this->hasMany(DppPassport::class, 'buyer_id');
    }
}