<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\ShipmentExceptionNotification;
use App\Notifications\ShipmentExceptionStatusNotification;

class ShipmentExceptionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'severity' => 'nullable|in:LOW,MEDIUM,HIGH',
            'status' => 'nullable|in:OPEN,INVESTIGATING,RESOLVED',
        ]);

        $query = ShipmentException::with('shipment');

        if (Auth::user()->role === 'customer') {
            $query->whereHas('shipment', function ($shipmentQuery) {
                $shipmentQuery->where('user_id', Auth::id());
            });
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('exception_type', 'LIKE', "%{$search}%")
                    ->orWhereHas('shipment', function ($shipmentQuery) use ($search) {
                        $shipmentQuery->where(
                            'tracking_number',
                            'LIKE',
                            "%{$search}%"
                        );
                    });
            });
        }

        if (!empty($validated['severity'])) {
            $query->where('severity', $validated['severity']);
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $exceptions = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('exceptions.index', compact('exceptions'));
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
            'operator'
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

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment exception reported successfully.');
    }

    public function update(Request $request, ShipmentException $exception)
    {
        $validated = $request->validate([
            'status' => 'required|in:OPEN,INVESTIGATING,RESOLVED',
        ]);

        $oldStatus = $exception->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with(
                'success',
                'Exception status remains unchanged.'
            );
        }

        $exception->update([
            'status' => $newStatus,
            'resolved_at' => $newStatus === 'RESOLVED'
                ? now()
                : null,
        ]);

        $exception->load('shipment');

        $staff = User::whereIn('role', [
            'administrator',
            'operator'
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

        return back()->with(
            'success',
            'Exception status updated successfully.'
        );
    }
}
