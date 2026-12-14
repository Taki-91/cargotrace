<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\DelayedShipmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AuditLogController;

// PUBLIC TRACKING
Route::get('/track', [PublicTrackingController::class, 'index'])
    ->name('tracking.index');

Route::post('/track', [PublicTrackingController::class, 'track'])
    ->name('tracking.search');

// AUTHENTICATION
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// AUTHENTICATED USERS
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // GLOBAL MAP
    Route::get('/global-map', [MapController::class, 'index'])
        ->name('map.index');

    // DELAYED SHIPMENTS
    Route::get('/delayed-shipments', [DelayedShipmentController::class, 'index'])
        ->name('shipments.delayed');

    // SHIPMENT INDEX
    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    // NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::put('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.readAll');

    // EXCEPTION VIEW
    Route::get('/exceptions', [ShipmentExceptionController::class, 'index'])
        ->name('exceptions.index');

    // CARRIER AND LOCATION LIST
    // ADMINISTRATOR AND OPERATOR CAN VIEW
    Route::middleware('role:administrator,operator')->group(function () {

        Route::get('/carriers', [CarrierController::class, 'index'])
            ->name('carriers.index');

        Route::get('/locations', [LocationController::class, 'index'])
            ->name('locations.index');
    });

    // ADMINISTRATOR AND LOGISTICS OPERATOR
    Route::middleware('role:administrator,operator')->group(function () {

        // SHIPMENT CREATE
        Route::get('/shipments/create', [ShipmentController::class, 'create'])
            ->name('shipments.create');

        // SHIPMENT STORE
        Route::post('/shipments', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        // SHIPMENT EDIT
        Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])
            ->name('shipments.edit');

        // SHIPMENT UPDATE
        Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])
            ->name('shipments.update');

        Route::patch('/shipments/{shipment}', [ShipmentController::class, 'update']);

        // SHIPMENT DELETE
        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])
            ->name('shipments.destroy');

        // TRACKING UPDATE
        Route::post('/shipments/{shipment}/tracking', [ShipmentController::class, 'storeTracking'])
            ->name('shipments.tracking.store');

        // EXCEPTION MANAGEMENT
        Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])
            ->name('exceptions.store');

        Route::put('/exceptions/{exception}', [ShipmentExceptionController::class, 'update'])
            ->name('exceptions.update');
    });

    // SHIPMENT DETAIL
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    // ADMINISTRATOR ONLY
    Route::middleware('role:administrator')->group(function () {

        // CARRIER MANAGEMENT
        Route::resource('carriers', CarrierController::class)
            ->except(['index']);

        // LOCATION MANAGEMENT
        Route::resource('locations', LocationController::class)
            ->except(['index']);

        // USER MANAGEMENT
        Route::resource('users', UserManagementController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        // AUDIT LOGS
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');
    });

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
