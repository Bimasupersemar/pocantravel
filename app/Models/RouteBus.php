<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RouteBus extends Model
{
    protected $table = 'route_bus';
    protected $fillable = ['route_id', 'bus_id', 'price'];

    public function route()
    {
        return $this->belongsTo(Routes::class);
    }

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }
}
