<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Maintenance::with('vehicle');

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by vehicle if provided
        if ($request->has('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter overdue maintenance
        if ($request->has('overdue') && $request->overdue) {
            $query->where('scheduled_date', '<', now())
                  ->where('status', 'pending');
        }

        $maintenances = $query->orderBy('scheduled_date', 'asc')
                             ->paginate($request->get('per_page', 15));

        return response()->json($maintenances);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => ['required', Rule::in(['oil_change', 'tire_rotation', 'brake_inspection', 'engine_tune_up', 'battery_check', 'other'])],
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'completed_date' => 'nullable|date',
            'cost' => 'nullable|numeric|min:0',
            'mileage' => 'nullable|integer|min:0',
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
            'service_provider' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($validated);

        return response()->json($maintenance->load('vehicle'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Maintenance $maintenance): JsonResponse
    {
        return response()->json($maintenance->load('vehicle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Maintenance $maintenance): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => ['required', Rule::in(['oil_change', 'tire_rotation', 'brake_inspection', 'engine_tune_up', 'battery_check', 'other'])],
            'description' => 'required|string',
            'scheduled_date' => 'required|date',
            'completed_date' => 'nullable|date',
            'cost' => 'nullable|numeric|min:0',
            'mileage' => 'nullable|integer|min:0',
            'status' => ['nullable', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
            'service_provider' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $maintenance->update($validated);

        return response()->json($maintenance->load('vehicle'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maintenance $maintenance): JsonResponse
    {
        $maintenance->delete();

        return response()->json(['message' => 'Maintenance record deleted successfully']);
    }
}
