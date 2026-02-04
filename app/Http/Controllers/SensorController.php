<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $sensors = Sensor::all();
        return view('sensor.index', compact('sensors'));
    }


    public function create()
    {
        return view('sensor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'value' => 'required|integer'
        ]);

        Sensor::create([
            'name' => $request->name,
            'value' => $request->value,
        ]);

        return redirect('/sensor');
    }

    public function edit($id)
    {
        $sensor = Sensor::findOrFail($id);
        return view('sensor.edit', compact('sensor'));
    }


    public function update(Request $request, $id)
    {
        $sensor = Sensor::findOrFail($id);

        $sensor->update([
            'name' => $request->name,
            'value' => $request->value
        ]);

        return redirect('/sensor');
    }


    public function destroy($id)
    {
        $sensor = Sensor::findOrFail($id);
        $sensor->delete();

        return redirect('/sensor');
    }
}
