<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::get('/sensor', [SensorController::class, 'index']);
Route::get('/sensor/create', [SensorController::class, 'create']);
Route::post('/sensor', [SensorController::class, 'store']);

Route::get('/sensor/{id}/edit', [SensorController::class, 'edit']);
Route::put('/sensor/{id}', [SensorController::class, 'update']);
Route::delete('/sensor/{id}', [SensorController::class, 'destroy']);


use App\Http\Controllers\DeviceController;  
Route::get('/device', [DeviceController::class, 'index']);