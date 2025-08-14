<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FuelRecord;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class FuelRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = FuelRecord::with(['vehicle', 'driver']);

        // Filter by vehicle if provided
        if ($request->has('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter by driver if provided
        if ($request->has('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        // Filter by fuel type if provided
        if ($request->has('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Date range filter
        if ($request->has('start_date')) {
            $query->whereDate('fuel_date', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('fuel_date', '<=', $request->end_date);
        }

        $fuelRecords = $query->orderBy('fuel_date', 'desc')
                            ->paginate($request->get('per_page', 15));

        return response()->json($fuelRecords);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'fuel_date' => 'required|date',
            'fuel_type' => ['required', Rule::in(['gasoline', 'diesel', 'electric'])],
            'quantity' => 'required|numeric|min:0',
            'cost_per_liter' => 'required|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'location' => 'nullable|string',
            'receipt_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $fuelRecord = FuelRecord::create($validated);

        return response()->json($fuelRecord->load(['vehicle', 'driver']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(FuelRecord $fuelRecord): JsonResponse
    {
        return response()->json($fuelRecord->load(['vehicle', 'driver']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FuelRecord $fuelRecord): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'fuel_date' => 'required|date',
            'fuel_type' => ['required', Rule::in(['gasoline', 'diesel', 'electric'])],
            'quantity' => 'required|numeric|min:0',
            'cost_per_liter' => 'required|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'location' => 'nullable|string',
            'receipt_number' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $fuelRecord->update($validated);

        return response()->json($fuelRecord->load(['vehicle', 'driver']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FuelRecord $fuelRecord): JsonResponse
    {
        $fuelRecord->delete();

        return response()->json(['message' => 'Fuel record deleted successfully']);
    }
}
