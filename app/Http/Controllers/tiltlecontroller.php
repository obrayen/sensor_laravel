<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class tiltlecontroller extends Controller
{
    public function index()
    {
        // data dummy
        $sensors = [
            ['name' => 'Sensor 1', 'value' => 5],
            ['name' => 'Sensor 2', 'value' => 30],
            ['name' => 'Sensor 3', 'value' => 180],
        ];

        return view('sensor.index', compact('sensors'));
    }

    public function create ()
    {
        return view('sensor.create');
    }
}
