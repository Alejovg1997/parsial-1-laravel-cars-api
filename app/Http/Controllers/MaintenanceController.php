<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\car;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of all maintenances.
     */
    public function index()
    {
        try {
            $maintenances = Maintenance::with('car')->get();
            return response()->json($maintenances, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving maintenances',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display only completed maintenances (is_completed = true) with their related car information.
     */
    public function completed()
    {
        try {
            $completedMaintenances = Maintenance::with('car')
                ->where('is_completed', true)
                ->get();
            
            return response()->json([
                'message' => 'Completed maintenances retrieved successfully',
                'count' => $completedMaintenances->count(),
                'data' => $completedMaintenances
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving completed maintenances',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created maintenance in storage.
     */
    public function store(Request $request)
    {
        // Validaciones
        $validatedData = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'maintenance_type' => 'required|string|max:255',
            'maintenance_description' => 'required|string',
            'maintenance_cost' => 'required|numeric|min:0',
            'maintenance_date' => 'required|date',
            'is_completed' => 'required|boolean',
            'mechanic_name' => 'nullable|string|max:255',
            'next_maintenance_km' => 'nullable|integer|min:0'
        ]);

        try {
            $maintenance = Maintenance::create($validatedData);
            return response()->json([
                'message' => 'Maintenance created successfully',
                'data' => $maintenance->load('car')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating maintenance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified maintenance.
     */
    public function show($id)
    {
        try {
            $maintenance = Maintenance::with('car')->findOrFail($id);
            return response()->json($maintenance, 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Maintenance not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving maintenance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified maintenance in storage.
     */
    public function update(Request $request, $id)
    {
        // Validaciones
        $validatedData = $request->validate([
            'car_id' => 'sometimes|required|exists:cars,id',
            'maintenance_type' => 'sometimes|required|string|max:255',
            'maintenance_description' => 'sometimes|required|string',
            'maintenance_cost' => 'sometimes|required|numeric|min:0',
            'maintenance_date' => 'sometimes|required|date',
            'is_completed' => 'sometimes|required|boolean',
            'mechanic_name' => 'nullable|string|max:255',
            'next_maintenance_km' => 'nullable|integer|min:0'
        ]);

        try {
            $maintenance = Maintenance::findOrFail($id);
            $maintenance->update($validatedData);
            
            return response()->json([
                'message' => 'Maintenance updated successfully',
                'data' => $maintenance->load('car')
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Maintenance not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error updating maintenance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified maintenance from storage.
     */
    public function destroy($id)
    {
        try {
            $maintenance = Maintenance::findOrFail($id);
            $maintenanceName = $maintenance->maintenance_type;
            $maintenance->delete();
            
            return response()->json([
                'message' => "Maintenance '{$maintenanceName}' deleted successfully"
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Maintenance not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error deleting maintenance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all maintenances for a specific car.
     */
    public function getByCarId($carId)
    {
        try {
            $car = car::findOrFail($carId);
            $maintenances = Maintenance::where('car_id', $carId)
                                     ->with('car')
                                     ->orderBy('maintenance_date', 'desc')
                                     ->get();
            
            return response()->json([
                'car' => $car,
                'maintenances' => $maintenances
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Car not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving maintenances',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
