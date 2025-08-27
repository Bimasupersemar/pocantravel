<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;
    
    public function schedules() {
        return $this->hasMany(Schedules::class);
    }

    protected $fillable = [
        'bus_name', 
        'bus_type',
        'seat_capacity',
    ];

}
