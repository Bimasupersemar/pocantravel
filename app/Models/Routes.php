<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Routes extends Model
{
    use HasFactory;

    protected $fillable = [
        'from',
        'destination',
    ];

    public function schedules() {
        return $this->hasMany(Schedules::class, 'route_id');
    }
}
