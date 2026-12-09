<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ShipmentApiController;
use App\Http\Controllers\Api\PublicTrackingController;
use App\Http\Controllers\Api\ShipmentExceptionApiController;
use App\Http\Controllers\Api\CarrierApiController;
use App\Http\Controllers\Api\LocationApiController;

// Public Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Tracking
Route::get('/track/{trackingNumber}', [PublicTrackingController::class, 'track']);

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Shipment Read
    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::get('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'tracking']);
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show']);

    // Carrier Read
    Route::get('/carriers', [CarrierApiController::class, 'index']);

    // Location Read
    Route::get('/locations', [LocationApiController::class, 'index']);

    // Administrator Only
    Route::middleware('role:administrator')->group(function () {
        Route::post('/carriers', [CarrierApiController::class, 'store']);
        Route::post('/locations', [LocationApiController::class, 'store']);
    });

    // Shipment Exception Read
    Route::get(
        '/shipments/{shipment}/exceptions',
        [ShipmentExceptionApiController::class, 'index']
    );

    // Administrator and Operator
    Route::middleware('role:administrator,operator')->group(function () {

        // Shipment CRUD
        Route::post('/shipments', [ShipmentApiController::class, 'store']);
        Route::put('/shipments/{shipment}', [ShipmentApiController::class, 'update']);
        Route::patch('/shipments/{shipment}', [ShipmentApiController::class, 'update']);
        Route::delete('/shipments/{shipment}', [ShipmentApiController::class, 'destroy']);

        // Tracking Event
        Route::post('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'storeTracking']);

        // Shipment Exception
        Route::post(
            '/shipments/{shipment}/exceptions',
            [ShipmentExceptionApiController::class, 'store']
        );

        Route::patch(
            '/exceptions/{exception}',
            [ShipmentExceptionApiController::class, 'update']
        );
    });
});
