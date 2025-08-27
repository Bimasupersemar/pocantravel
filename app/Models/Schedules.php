<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Route;

class Schedules extends Model
{
    use HasFactory;

    public function bus() {
        return $this->belongsTo(Bus::class, 'bus_id');
    }
    public function route() {
        return $this->belongsTo(Routes::class, 'route_id');
    }
  public function routeBus()
{
    return $this->belongsTo(RouteBus::class, 'route_id', 'route_id')
                ->where('bus_id', $this->bus_id);
}


    public function orders() {
        return $this->hasMany(Order::class);
    }

    protected $fillable = [
        'bus_id',
        'route_id',
        'departure_time',
        'arrival_time',
        'status',
    ];
}
