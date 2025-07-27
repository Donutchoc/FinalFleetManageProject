<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpage');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/DriverManagement', function () {
    return view('DriverManagement');
})->middleware(['auth', 'verified'])->name('DriverManagement');

Route::get('/FuelMaintenance', function () {
    return view('FuelMaintenance');
})->middleware(['auth', 'verified'])->name('FuelMaintenance');

use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/customlogin', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('customlogin');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
