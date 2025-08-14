<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Trip;
use App\Models\Maintenance;
use App\Models\FuelRecord;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'total_drivers' => Driver::count(),
            'active_drivers' => Driver::where('status', 'active')->count(),
            'active_trips' => Trip::where('status', 'in_progress')->count(),
            'pending_maintenance' => Maintenance::where('status', 'pending')->count(),
            'overdue_maintenance' => Maintenance::where('scheduled_date', '<', now())
                                              ->where('status', 'pending')
                                              ->count(),
        ];

        return response()->json($stats);
    }

    public function recentTrips(): JsonResponse
    {
        $trips = Trip::with(['vehicle', 'driver'])
                    ->orderBy('start_time', 'desc')
                    ->limit(10)
                    ->get();

        return response()->json($trips);
    }

    public function upcomingMaintenance(): JsonResponse
    {
        $maintenance = Maintenance::with('vehicle')
                                 ->where('status', 'pending')
                                 ->orderBy('scheduled_date', 'asc')
                                 ->limit(10)
                                 ->get();

        return response()->json($maintenance);
    }

    public function fuelConsumption(): JsonResponse
    {
        $fuelData = FuelRecord::selectRaw('DATE(fuel_date) as date, SUM(quantity) as total_fuel, SUM(total_cost) as total_cost')
                             ->where('fuel_date', '>=', now()->subDays(30))
                             ->groupBy('date')
                             ->orderBy('date')
                             ->get();

        return response()->json($fuelData);
    }
}
