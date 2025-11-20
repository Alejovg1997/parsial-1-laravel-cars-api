<?php

namespace App\Http\Controllers\Web;
use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance;
use App\Models\Car;

class MaintenanceWebController extends Controller
{
    //
    public function index(Request $request)
    {
        $search = $request->input('search');

        $maintenances = Maintenance::with('car')
            ->when($search, function ($q, $s) {
                $q->where('maintenance_type', 'like', "%{$s}%")
                    ->orWhere('maintenance_description', 'like', "%{$s}%")
                    ->orWhere('mechanic_name', 'like', "%{$s}%")
                    ->orWhereHas('car', function ($qc) use ($s) {
                        $qc->where('brand', 'like', "%{$s}%")
                           ->orWhere('model', 'like', "%{$s}%");
                    });
            })->get();

        return Inertia::render('Maintenances/Index', [
            'maintenances'=> $maintenances,
            'cars'=> Car::all(),
            'message' => session('message'),
            'search' => $search,
        ]);
    }
    public function create()
    {
        return Inertia::render('Maintenances/Create', [
            
            'cars'=> Car::all()
        ]);
    }
    public function show(Maintenance $maintenance)
    {
        return Inertia::render('Maintenances/Show', [
            'maintenance'=> $maintenance->load('car')
        ]);
    }
    public function edit(Maintenance $maintenance)
    {
        return Inertia::render('Maintenances/Edit', [
            'maintenance'=> $maintenance->load('car'),
            'cars'=> Car::all()
        ]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'maintenance_type' => 'required|string|min:3|max:100',
            'maintenance_description' => 'required|string|min:5|max:1000',
            'maintenance_date' => 'required|date',
            'maintenance_cost' => 'required|numeric|min:0|max:1000000',
            'mechanic_name' => 'nullable|string|min:3|max:100',
            'next_maintenance_km' => 'nullable|integer|min:0|max:1000000',
            'is_completed' => 'sometimes|boolean',
        ]);

        // Ensure checkbox / boolean field is present (unchecked checkboxes are not sent)
        if (! array_key_exists('is_completed', $data)) {
            $data['is_completed'] = false;
        }

        $maintenance = Maintenance::create($data);

        return redirect()->route('maintenances.show', $maintenance)->with('message', 'Mantenimiento creado correctamente.');
    }
    public function update(Request $request, Maintenance $maintenance)
    {
        $data = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'maintenance_type' => 'required|string|min:3|max:100',
            'maintenance_description' => 'required|string|min:5|max:1000',
            'maintenance_date' => 'required|date',
            'maintenance_cost' => 'required|numeric|min:0|max:1000000',
            'mechanic_name' => 'nullable|string|min:3|max:100',
            'next_maintenance_km' => 'nullable|integer|min:0|max:1000000',
            'is_completed' => 'sometimes|boolean',
        ]);

        // Ensure checkbox / boolean field is present (unchecked checkboxes are not sent)
        if (! array_key_exists('is_completed', $data)) {
            $data['is_completed'] = false;
        }

        $maintenance->update($data);

        return redirect()->route('maintenances.show', $maintenance)->with('message', 'Mantenimiento actualizado correctamente.');
    }
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenances.index')->with('message', 'Mantenimiento eliminado correctamente.');
    }
}
