<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\Request;
use App\Notifications\ShipmentExceptionNotification;
use App\Notifications\ShipmentExceptionStatusNotification;

class ShipmentExceptionApiController extends Controller
{
    public function index(Request $request, Shipment $shipment)
    {
        // Customer hanya boleh melihat exception miliknya.
        if (
            $request->user()->role === 'customer' &&
            $shipment->user_id !== $request->user()->id
        ) {
            return response()->json([
                'message' => 'You are not authorized to view these exceptions.',
            ], 403);
        }

        $exceptions = $shipment->exceptions()
            ->latest()
            ->paginate(10);

        return response()->json($exceptions);
    }

    public function store(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'exception_type' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'severity' => 'required|in:LOW,MEDIUM,HIGH',
        ]);

        $exception = ShipmentException::create([
            'shipment_id' => $shipment->id,
            'exception_type' => $validated['exception_type'],
            'description' => $validated['description'],
            'severity' => $validated['severity'],
            'status' => 'OPEN',
            'reported_at' => now(),
        ]);

        $staff = User::whereIn('role', [
            'administrator',
            'operator',
        ])->get();

        foreach ($staff as $user) {
            $user->notify(
                new ShipmentExceptionNotification($exception)
            );
        }

        $owner = $shipment->user;

        if ($owner) {
            $owner->notify(
                new ShipmentExceptionNotification($exception)
            );
        }

        return response()->json([
            'message' => 'Shipment exception created successfully.',
            'exception' => $exception,
        ], 201);
    }

    public function update(Request $request, ShipmentException $exception)
    {
        $validated = $request->validate([
            'status' => 'required|in:OPEN,INVESTIGATING,RESOLVED',
        ]);

        $oldStatus = $exception->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return response()->json([
                'message' => 'Exception status remains unchanged.',
                'exception' => $exception,
            ]);
        }

        $exception->update([
            'status' => $newStatus,
            'resolved_at' => $newStatus === 'RESOLVED'
                ? now()
                : null,
        ]);

        $exception->load('shipment.user');

        $staff = User::whereIn('role', [
            'administrator',
            'operator',
        ])->get();

        foreach ($staff as $user) {
            $user->notify(
                new ShipmentExceptionStatusNotification(
                    $exception,
                    $oldStatus,
                    $newStatus
                )
            );
        }

        $owner = $exception->shipment->user;

        if ($owner) {
            $owner->notify(
                new ShipmentExceptionStatusNotification(
                    $exception,
                    $oldStatus,
                    $newStatus
                )
            );
        }

        return response()->json([
            'message' => 'Exception status updated successfully.',
            'exception' => $exception,
        ]);
    }
}
