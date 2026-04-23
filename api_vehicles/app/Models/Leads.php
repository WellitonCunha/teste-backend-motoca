<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leads extends Model
{
    use SoftDeletes, HasFactory; 

    protected $fillable = ['name', 'email', 'phone', 'message', 'id_vehicles'];

    public function vehicles() {
        return $this->belongsTo(Vehicles::class);
    }
}
