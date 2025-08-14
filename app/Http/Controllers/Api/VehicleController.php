<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Vehicle::query();

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('license_plate', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->paginate($request->get('per_page', 15));

        return response()->json($vehicles);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'license_plate' => 'required|string|unique:vehicles',
            'make' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'vin' => 'nullable|string|unique:vehicles',
            'color' => 'nullable|string',
            'fuel_type' => ['required', Rule::in(['gasoline', 'diesel', 'electric', 'hybrid'])],
            'capacity' => 'nullable|numeric|min:0',
            'mileage' => 'nullable|integer|min:0',
            'status' => ['nullable', Rule::in(['active', 'inactive', 'maintenance', 'retired'])],
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date',
            'registration_expiry' => 'nullable|date',
        ]);

        $vehicle = Vehicle::create($validated);

        return response()->json($vehicle, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle): JsonResponse
    {
        return response()->json($vehicle->load(['trips', 'maintenances', 'fuelRecords']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehicle): JsonResponse
    {
        $validated = $request->validate([
            'license_plate' => 'required|string|unique:vehicles,license_plate,' . $vehicle->id,
            'make' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'vin' => 'nullable|string|unique:vehicles,vin,' . $vehicle->id,
            'color' => 'nullable|string',
            'fuel_type' => ['required', Rule::in(['gasoline', 'diesel', 'electric', 'hybrid'])],
            'capacity' => 'nullable|numeric|min:0',
            'mileage' => 'nullable|integer|min:0',
            'status' => ['nullable', Rule::in(['active', 'inactive', 'maintenance', 'retired'])],
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date',
            'registration_expiry' => 'nullable|date',
        ]);

        $vehicle->update($validated);

        return response()->json($vehicle);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $vehicle->delete();

        return response()->json(['message' => 'Vehicle deleted successfully']);
    }
}
