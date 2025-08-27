<?php

namespace App\Http\Controllers;

use App\Models\Schedules;
use App\Models\Bus;
use App\Models\Routes;
use Illuminate\Http\Request;
use Route;

class SchedulesController extends Controller
{
    public function index()
    {
        
        $schedules = Schedules::with(['bus', 'route'])->get();
        return view('admin.schedules.index', compact('schedules'));
    }


   public function publicIndex() {
    $route = Routes::all();
    $schedules = Schedules::with(['bus','route'])->get();
    return view('/dashboard', compact('schedules', 'route'));
}
    public function create()
    {
        $buses = Bus::all();
        $routes = Routes::all();
        return view('admin.schedules.create', compact('buses', 'routes'));
    }

    public function store(Request $request)
    {
       $request->validate([
    'bus_id' => 'required|exists:buses,id',
    'route_id' => 'required|exists:routes,id',
    'departure_time' => 'required|date_format:Y-m-d\TH:i|after_or_equal:now',
    'arrival_time' => 'required|date_format:Y-m-d\TH:i|after:departure_time',
]);



$departure = date('Y-m-d H:i:s', strtotime($request->departure_time));
$arrival = date('Y-m-d H:i:s', strtotime($request->arrival_time));

    Schedules::create([
    'bus_id' => $request->bus_id,
    'route_id' => $request->route_id,
    'departure_time' => $departure,
    'arrival_time' => $arrival,
]);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function show(Schedules $schedule)
    {
        $schedule->load(['bus', 'route']);
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedules $schedule)
    {
        $buses = Bus::all();
        $routes = Routes::all();
        return view('admin.schedules.edit', compact('schedule', 'buses', 'routes'));
    }

    public function update(Request $request, Schedules $schedule)
    {
        $request->validate([
            'bus_id' => 'required|exists:buses,id',
            'route_id' => 'required|exists:routes,id',
           'departure_time' => 'required|date_format:Y-m-d\TH:i',
          'arrival_time'   => 'required|date_format:Y-m-d\TH:i',
        ]);

        $schedule->update([
            'bus_id' => $request->bus_id,
            'route_id' => $request->route_id,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
        ]);

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function destroy(Schedules $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }
    public function search(Request $request)
{
    $from = $request->input('from');
    $destination = $request->input('destination');
    $date = $request->input('date');

    $schedules = Schedules::with(['bus', 'route'])
        ->whereHas('route', function($query) use ($from, $destination) {
            if ($from) $query->where('from', 'LIKE', "%$from%");
            if ($destination) $query->where('destination', 'LIKE', "%$destination%");
        })
        ->when($date, function($query, $date) {
            return $query->whereDate('departure_time', $date);
        })
        ->get();

    return view('dashboard', compact('schedules'));
}

}
