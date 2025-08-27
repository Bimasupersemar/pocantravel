<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buses = Bus::all();
        return view('buses.index', compact('buses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bus_name' => 'required|string|max:20|unique:buses',
            'bus_type' => 'required|in:Ekonomi,VIP,Executive',
            'seat_capacity' => 'required|integer|min:1',
        ]);

        Bus::create($request->all());
        return redirect()->route('buses.index')->with('success', 'Bus Ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bus $bus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bus = Bus::findOrFail($id);
        return view('buses.edit', compact('bus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'bus_name' => 'required|string|max:100',
            'bus_type' => 'required|in:Ekonomi, VIP, Executive',
            'seat_capacity' => 'required|integer|min:1',
        ]);

        $bus = Bus::findOrFail($id);
        $bus->update($request->only(['bus_name', 'bus_type', 'seat_capacity']));

        return redirect()->route('buses.index')->with('success', 'Bus berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();

        return redirect()->route('buses.index')->with('success', 'Bus dihapus');

    }
}
