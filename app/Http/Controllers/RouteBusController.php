<?php
namespace App\Http\Controllers;

use App\Models\RouteBus;
use App\Models\Routes;
use App\Models\Bus;
use Illuminate\Http\Request;

class RouteBusController extends Controller
{

    public function index() {
      $routebus = RouteBus::all();
      return view('dashboard', compact('routebus'));
        
    }
    public function create()
    {
        $routes = Routes::all();
        $buses = Bus::all();
        return view('admin.routebus.create', compact('routes', 'buses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'price' => 'required|numeric|min:0',
        ]);

        RouteBus::create($request->all());

        return redirect()->route('schedules.create')->with('success', 'Berhasil ditambah');
    }
}
