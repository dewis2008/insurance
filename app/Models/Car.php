<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'year',
        'color',
        'price',
        'engine',
        'fuel_type',
        'mileage',
        'vin',
        'owner_id',


    ];

    public function owner() {
        return $this->belongsTo(Owner::class);
    }
}
