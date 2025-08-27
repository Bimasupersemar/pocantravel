<?php

namespace App\Http\Controllers;

use App\Models\Routes;
use Illuminate\Http\Request;

class RoutesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $routes = Routes::all();
        return view('admin.routes.index', compact('routes'));

    }
    public function create()
    {
        return view('admin.routes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
        ]);

        Routes::create($request->all());
        return redirect()->route('routebus.create')->with('success', 'Berhasil ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Routes $routes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $route = Routes::findOrFail($id);
        return view('routes.edit', compact('routes'));
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, $id)
    {
        $request->validate([
            'from' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
        ]);

        $route = Routes::findOrFail($id);
        $route->update($request->all());

        return redirect()->route('routes.index')->with('success', 'Rute berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $route = Routes::findOrFail($id);
        $route->delete();

        return redirect()->route('routes.index')->with('success', 'Rute berhasil dihapus.');
    }
}
