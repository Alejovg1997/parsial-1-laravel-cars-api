<?php
use App\Http\Controllers\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('hello', function(){
    return response()->json(['message'=>'Hello, World!']);
});

// API routes prefixed with name 'api.' to avoid collision with web routes
Route::name('api.')->group(function () {
    Route::apiResource('cars', CarController::class);
    Route::apiResource('maintenances', \App\Http\Controllers\MaintenanceController::class);

    // Rutas adicionales para mantenimientos
    // Route::get('cars/{carId}/maintenances', [\App\Http\Controllers\MaintenanceController::class, 'getByCarId']);
    Route::get('maintenances-completed', [\App\Http\Controllers\MaintenanceController::class, 'completed'])->name('maintenances.completed');
});

//Route::get('/cars', [CarController::class, 'index']);