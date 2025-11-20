<?php

namespace App\Http\Controllers;

use App\Models\car;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cars = car::all();
        return response()->json($cars);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        //
        $car=new car();
        $car->brand=$request->input('brand');
        $car->model=$request->input('model');
        $car->year=$request->input('year');  
        $car->color=$request->input('color');
        $car->price=$request->input('price');
        $car->is_available=$request->input('is_available');
        $car->barcode=$request->input('barcode');  // ← LÍNEA AGREGADA
        $car->save();

        return response()->json([
            'message' => 'Car created successfully',
            'data' => $car
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(car $car)
    {
        //
        return $car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, car $car)
    {
        //
        if($car->update($request->all())){
            return response()->json(['message'=>'Car updated successfully'],200);
        }
        return response()->json(['message'=>'Error updating car'],500);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(car $car)
    {
        //
        if($car->null){
            return response()->json(['message'=>'Car not found'],404);
        }
        $car->delete();
        return response()->json(['message'=>'Car deleted successfully'],200);
    }
}
