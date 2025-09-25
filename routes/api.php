<?php
use App\Http\Controllers\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('hello', function(){
    return response()->json(['message'=>'Hello, World!']);
});
Route::apiResource('cars', CarController::class);
 //Route::get('/cars', [CarController::class, 'index']);