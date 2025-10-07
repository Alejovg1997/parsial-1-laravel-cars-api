<?php
use App\Http\Controllers\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('hello', function(){
    return response()->json(['message'=>'Hello, World!']);
});

Route::apiResource('cars', CarController::class);
Route::apiResource('maintenances', \App\Http\Controllers\MaintenanceController::class);

// Rutas adicionales para mantenimientos
//Route::get('cars/{carId}/maintenances', [\App\Http\Controllers\MaintenanceController::class, 'getByCarId']);
Route::get('maintenances-completed', [\App\Http\Controllers\MaintenanceController::class, 'completed']);

//Route::get('/cars', [CarController::class, 'index']);