<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $sensors = Sensor::latest()->get();
        return view('sensor.index', compact('sensors'));
    }

    public function create()
    {
        return view('sensor.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sensor' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'data' => 'required|string|max:255',
            'value' => 'required|string|max:255',
        ]);

        Sensor::create($validated);

        return redirect()->route('sensor.index')
            ->with('success', 'Sensor berhasil ditambahkan!');
    }

    public function edit(Sensor $sensor)
    {
        return view('sensor.edit', compact('sensor'));
    }

    public function update(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'nama_sensor' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'data' => 'required|string|max:255',
            'value' => 'required|string|max:255',
        ]);

        $sensor->update($validated);

        return redirect()->route('sensor.index')
            ->with('success', 'Sensor berhasil diupdate!');
    }

    public function destroy(Sensor $sensor)
    {
        $sensor->delete();

        return redirect()->route('sensor.index')
            ->with('success', 'Sensor berhasil dihapus!');
    }
}
