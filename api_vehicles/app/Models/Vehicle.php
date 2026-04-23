<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = ['type', 'brand', 'model', 'year', 'price', 'color', 'mileage'];

    public function leads() {
        return $this->hasMany(Leads::class);
    }

}
