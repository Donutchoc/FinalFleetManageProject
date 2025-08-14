<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\DriverController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpage');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'admin'])->name('dashboard');

// Customer Dashboard Route
Route::get('/customer-dashboard', function () {
    return view('CustomerDashboard');
})->middleware(['auth', 'verified'])->name('customer.dashboard');

Route::get('/DriverManagement', function () {
    return view('DriverManagement');
})->middleware(['auth', 'verified', 'admin'])->name('DriverManagement');

Route::get('/FuelMaintenance', function () {
    return view('FuelMaintenance');
})->middleware(['auth', 'verified', 'admin'])->name('FuelMaintenance');

Route::get('/VehicleManagement', function () {
    return view('VehicleManagement');
})->middleware(['auth', 'verified', 'admin'])->name('VehicleManagement');

Route::get('/TripManagement', function () {
    return view('TripManagement');
})->middleware(['auth', 'verified', 'admin'])->name('TripManagement');

Route::get('/MaintenanceManagement', function () {
    return view('MaintenanceManagement');
})->middleware(['auth', 'verified', 'admin'])->name('MaintenanceManagement');

Route::get('/InsuranceManagement', function () {
    return view('InsuranceManagement');
})->middleware(['auth', 'verified', 'admin'])->name('InsuranceManagement');

Route::get('/AccidentReports', function () {
    return view('AccidentReports');
})->middleware(['auth', 'verified', 'admin'])->name('AccidentReports');

Route::get('/InventoryManagement', function () {
    return view('InventoryManagement');
})->middleware(['auth', 'verified', 'admin'])->name('InventoryManagement');

use App\Http\Controllers\UserController;

Route::get('/UserManagement', [UserController::class, 'index'])->middleware(['auth', 'verified', 'admin'])->name('UserManagement');

Route::get('/Settings', function () {
    return view('Settings');
})->middleware(['auth', 'verified'])->name('Settings');

use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/customlogin', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('customlogin');

// API Routes for AJAX requests
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/api/drivers', [DriverController::class, 'index'])->name('api.drivers.index');
    Route::post('/api/drivers', [DriverController::class, 'store'])->name('api.drivers.store');
    Route::get('/api/drivers/{driver}', [DriverController::class, 'show'])->name('api.drivers.show');
    Route::put('/api/drivers/{driver}', [DriverController::class, 'update'])->name('api.drivers.update');
    Route::delete('/api/drivers/{driver}', [DriverController::class, 'destroy'])->name('api.drivers.destroy');
    
    // User Management API Routes
    Route::get('/api/users', [UserController::class, 'index'])->name('api.users.index');
    Route::post('/api/users', [UserController::class, 'store'])->name('api.users.store');
    Route::get('/api/users/{user}', [UserController::class, 'show'])->name('api.users.show');
    Route::get('/api/users/{user}/edit', [UserController::class, 'edit'])->name('api.users.edit');
    Route::put('/api/users/{user}', [UserController::class, 'update'])->name('api.users.update');
    Route::delete('/api/users/{user}', [UserController::class, 'destroy'])->name('api.users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';