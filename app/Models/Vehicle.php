<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lead;

class Vehicle extends Model
{
    protected $fillable = [
        'type',
        'brand',
        'model',
        'year',
        'price',
        'color',
        'mileage'
    ];

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}