<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'serial_number' => 'required',
            'topic' => 'required'
        ]);

        \App\Models\Device::create([
            'serial_number' => $request->serial_number,
            'topic' => $request->topic
        ]);

        return redirect('/device');
    }

    public function destroy($id)
    {
        $device = \App\Models\Device::findOrFail($id);
        $device->delete();

        return redirect('/device');
    }

    public function update(Request $request, $id)
    {
        $device = \App\Models\Device::findOrFail($id);

        $device->update([
            'serial_number' => $request->serial_number,
            'topic' => $request->topic
        ]);

        return redirect('/device');
    }

    public function index()
    {
        $devices = \App\Models\Device::all();
        return view('device.index', compact('devices'));
    }
}
