<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentApiController;
use App\Http\Controllers\Api\PublicTrackingController;

// Public Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Tracking API
Route::get('/track/{trackingNumber}', [PublicTrackingController::class, 'track']);

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Shipment API
    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show']);

});
