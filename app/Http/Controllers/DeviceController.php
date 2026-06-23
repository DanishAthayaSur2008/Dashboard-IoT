<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Device;

class DeviceController extends Controller
{
    // Menggunakan pagination jika data banyak, atau ganti ke Device::all() sesuai kebutuhan Anda
    public function index()
    {
        $devices = Device::latest()->paginate(10);
        return view('device.index', compact('devices'));
    }

    // Method create() dihapus karena sudah diganti Modal

    public function store(Request $request)
    {
        $request->validate([
            'serial_number' => 'required|string|max:255',
            'topic' => 'required|string|max:255'
        ]);

        Device::create($request->all());

        return redirect()->route('device.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    // Method edit() dihapus karena sudah diganti Modal

    public function update(Request $request, $id)
    {
        $request->validate([
            'serial_number' => 'required|string|max:255',
            'topic' => 'required|string|max:255'
        ]);

        $device = Device::findOrFail($id);
        $device->update($request->all());

        return redirect()->route('device.index')
                         ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Device::destroy($id);

        return redirect()->route('device.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
