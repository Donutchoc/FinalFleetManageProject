<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class TripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Trip::with(['vehicle', 'driver']);

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by vehicle if provided
        if ($request->has('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter by driver if provided
        if ($request->has('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        // Date range filter
        if ($request->has('start_date')) {
            $query->whereDate('start_time', '>=', $request->start_date);
        }
        if ($request->has('end_date')) {
            $query->whereDate('start_time', '<=', $request->end_date);
        }

        $trips = $query->orderBy('start_time', 'desc')
                      ->paginate($request->get('per_page', 15));

        return response()->json($trips);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_location' => 'required|string',
            'end_location' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'start_mileage' => 'required|integer|min:0',
            'end_mileage' => 'nullable|integer|min:0|gte:start_mileage',
            'distance' => 'nullable|numeric|min:0',
            'status' => ['nullable', Rule::in(['scheduled', 'in_progress', 'completed', 'cancelled'])],
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $trip = Trip::create($validated);

        return response()->json($trip->load(['vehicle', 'driver']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Trip $trip): JsonResponse
    {
        return response()->json($trip->load(['vehicle', 'driver']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trip $trip): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_location' => 'required|string',
            'end_location' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after:start_time',
            'start_mileage' => 'required|integer|min:0',
            'end_mileage' => 'nullable|integer|min:0|gte:start_mileage',
            'distance' => 'nullable|numeric|min:0',
            'status' => ['nullable', Rule::in(['scheduled', 'in_progress', 'completed', 'cancelled'])],
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $trip->update($validated);

        return response()->json($trip->load(['vehicle', 'driver']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trip $trip): JsonResponse
    {
        $trip->delete();

        return response()->json(['message' => 'Trip deleted successfully']);
    }
}
