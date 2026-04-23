<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\LeadsController;

Route::post('/login', [AuthController::class, 'login'])->name('user.login');
Route::post('/register', [AuthController::class, 'register'])->name('user.registre');
Route::post('/logout', [AuthController::class, 'logout'])->name('user.logout');

Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

Route::middleware(['auth:api'])->group(function () {
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::put('/vehicles/{id}', [VehicleController::class, 'update'])->name('vehicles.update');
    Route::delete('/vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
});

Route::post('/leads', [LeadsController::class, 'store'])->name('leads.store');
Route::put('/leads/{id}', [LeadsController::class, 'update'])->name('leads.update');
Route::delete('/leads/{id}', [LeadsController::class, 'destroy'])->name('leads.destroy');

Route::middleware(['auth:api'])->group(function () {
    Route::get('/leads', [LeadsController::class, 'index'])->name('leads.index');
    Route::get('/leads/{id}', [LeadsController::class, 'show'])->name('leads.show');
});