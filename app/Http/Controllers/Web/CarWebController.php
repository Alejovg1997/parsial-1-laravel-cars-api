<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Inertia\Inertia;
use Illuminate\Http\Request;

use function Termwind\render;

class CarWebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $cars = Car::when($search, function ($q, $s) {
            $q->where('brand', 'like', "%{$s}%")
                ->orWhere('model', 'like', "%{$s}%")
                ->orWhere('barcode', 'like', "%{$s}%");
        })->get();

        return Inertia::render('Cars/Index', [
            'cars' => $cars,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return Inertia::render('Cars/Create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        //
        // Use the validated data from the Form Request (StoreCarRequest)
        $data = $request->validated();
        // Ensure checkbox / boolean field is present (unchecked checkboxes are not sent)
        if (! array_key_exists('is_available', $data)) {
            $data['is_available'] = false;
        }
        $car = Car::create($data);

        return redirect()->route('cars.show', $car)->with('success', 'Auto agregado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
        return Inertia::render('Cars/Show', [
            'car' => $car
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        //
        return Inertia::render('Cars/Edit', [
            'car' => $car
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, Car $car)
    {
        //
        $data = $request->validated();
        if (! array_key_exists('is_available', $data)) {
            $data['is_available'] = false;
        }
        $car->update($data);
        return redirect()->route('cars.show', $car)->with('success', 'Auto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Auto eliminado correctamente.');

    }
}
