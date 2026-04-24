<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\VehicleController;


Route::post('/login', [AuthController::class, 'login']);

// Public routes
Route::get('/vehicles', [VehicleController::class, 'index']);
Route::get('vehicles/{vehicle}', [VehicleController::class, 'show']);
Route::post('/leads', [LeadController::class, 'store']);

// Private routes
Route::middleware('auth:sanctum')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post('/vehicles', [VehicleController::class, 'store']);
    Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update']);
    Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy']);

    Route::get('/leads', [LeadController::class, 'index']);
    Route::get('/vehicles/{vehicle}/leads', [LeadController::class, 'indexByVehicle']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
});






