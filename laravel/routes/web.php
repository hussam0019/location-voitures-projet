<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', fn () => view('home'))->name('home');
Route::get('/catalogue', [VehicleController::class, 'index'])->name('catalogue');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Logged-in users only
Route::middleware('auth')->group(function () {
    Route::get('/my-rentals', [RentalController::class, 'index'])->name('rentals.index');
    Route::post('/vehicles/{id}/rent', [RentalController::class, 'store'])->name('rentals.store');

    // Owner dashboard ("Devenir propriétaire" / "Mes voitures")
    Route::get('/owner', [OwnerController::class, 'index'])->name('owner.dashboard');
    Route::post('/owner/agency', [OwnerController::class, 'createAgency'])->name('owner.agency.store');
    Route::post('/owner/vehicles', [OwnerController::class, 'storeVehicle'])->name('owner.vehicles.store');
    Route::delete('/owner/vehicles/{id}', [OwnerController::class, 'destroyVehicle'])->name('owner.vehicles.destroy');
    Route::post('/owner/rentals/{id}/status', [OwnerController::class, 'updateRentalStatus'])->name('owner.rentals.status');
});
