<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Notifications\ShipmentStatusNotification;
use App\Notifications\ShipmentCreatedNotification;
use App\Helpers\AuditLogger;

class ShipmentController extends Controller
{
    private const CURRENCIES = [
        'IDR',
        'USD',
        'EUR',
        'GBP',
        'SGD',
        'JPY',
        'CNY',
    ];

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            'carrier_id' => 'nullable|integer|exists:carriers,id',
        ]);

        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation'
        ]);

        if (Auth::user()->role === 'customer') {
            $query->where('user_id', Auth::id());
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'LIKE', "%{$search}%")
                    ->orWhere('recipient_name', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['carrier_id'])) {
            $query->where('carrier_id', $validated['carrier_id']);
        }

        $shipments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $carriers = Carrier::orderBy('name')->get();

        return view('shipments.index', compact(
            'shipments',
            'carriers'
        ));
    }

    public function create()
    {
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $currencies = self::CURRENCIES;

        return view('shipments.create', compact(
            'carriers',
            'locations',
            'customers',
            'currencies'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],
            'carrier_id' => 'required|exists:carriers,id',
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => 'required|different:origin_location_id|exists:locations,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'nullable|string|max:30',
            'recipient_address' => 'nullable|string',
            'weight' => 'required|numeric|min:0.01',
            'shipping_cost' => 'required|numeric|min:0',
            'currency_code' => [
                'required',
                Rule::in(self::CURRENCIES),
            ],
            'estimated_delivery_at' => 'nullable|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $validated['tracking_number'] = 'CT-' . strtoupper(uniqid());
        $validated['status'] = 'CREATED';

        $shipment = Shipment::create($validated);

        TrackingEvent::create([
            'shipment_id' => $shipment->id,
            'location_id' => $shipment->origin_location_id,
            'status' => 'CREATED',
            'description' => 'Shipment has been created.',
            'event_time' => now(),
            'recorded_by' => Auth::id(),
        ]);

        AuditLogger::log(
            'CREATE',
            'Shipment',
            $shipment->id,
            'Created shipment ' . $shipment->tracking_number
        );

        // Notifikasi untuk seluruh Admin dan Operator.
        $staff = User::whereIn('role', [
            'administrator',
            'operator'
        ])->get();

        foreach ($staff as $user) {
            $user->notify(
                new ShipmentCreatedNotification($shipment)
            );
        }

        // Notifikasi untuk Customer pemilik shipment.
        $owner = User::find($shipment->user_id);

        if ($owner) {
            $owner->notify(
                new ShipmentCreatedNotification($shipment)
            );
        }

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment created successfully.');
    }

    public function show(Shipment $shipment)
    {
        if (
            Auth::user()->role === 'customer' &&
            $shipment->user_id !== Auth::id()
        ) {
            abort(403, 'You are not authorized to view this shipment.');
        }

        $shipment->load([
            'carrier',
            'originLocation',
            'destinationLocation',
            'items',
            'trackingEvents.location'
        ]);

        $locations = Location::all();

        return view('shipments.show', compact(
            'shipment',
            'locations'
        ));
    }

    public function edit(Shipment $shipment)
    {
        $carriers = Carrier::where('is_active', true)->get();
        $locations = Location::all();

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        $currencies = self::CURRENCIES;

        return view('shipments.edit', compact(
            'shipment',
            'carriers',
            'locations',
            'customers',
            'currencies'
        ));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],
            'carrier_id' => 'required|exists:carriers,id',
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => 'required|different:origin_location_id|exists:locations,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_phone' => 'nullable|string|max:30',
            'recipient_address' => 'nullable|string',
            'weight' => 'required|numeric|min:0.01',
            'shipping_cost' => 'required|numeric|min:0',
            'currency_code' => [
                'required',
                Rule::in(self::CURRENCIES),
            ],
            'estimated_delivery_at' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $shipment->update($validated);

        AuditLogger::log(
            'UPDATE',
            'Shipment',
            $shipment->id,
            'Updated shipment ' . $shipment->tracking_number
        );

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Shipment updated successfully.');
    }

    public function destroy(Shipment $shipment)
    {
        $trackingNumber = $shipment->tracking_number;
        $shipmentId = $shipment->id;

        $shipment->delete();

        AuditLogger::log(
            'DELETE',
            'Shipment',
            $shipmentId,
            'Deleted shipment ' . $trackingNumber
        );

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment deleted successfully.');
    }

    public function storeTracking(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => 'required|in:BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED',
            'location_id' => 'required|exists:locations,id',
            'description' => 'required|string|max:1000',
        ]);

        $allowedTransitions = [
            'CREATED' => ['BOOKED'],
            'BOOKED' => ['PICKED_UP'],
            'PICKED_UP' => ['IN_TRANSIT'],
            'IN_TRANSIT' => ['DELIVERED'],
            'DELIVERED' => [],
        ];

        if (!in_array(
            $validated['status'],
            $allowedTransitions[$shipment->status] ?? []
        )) {
            return back()->withErrors([
                'status' => 'Invalid shipment status transition.'
            ]);
        }

        $oldStatus = $shipment->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use (
            $validated,
            $shipment,
            $newStatus
        ) {
            $shipment->update([
                'status' => $newStatus,
                'actual_delivery_at' => $newStatus === 'DELIVERED'
                    ? now()
                    : $shipment->actual_delivery_at,
            ]);

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $validated['location_id'],
                'status' => $newStatus,
                'description' => $validated['description'],
                'event_time' => now(),
                'recorded_by' => Auth::id(),
            ]);
        });

        AuditLogger::log(
            'UPDATE_STATUS',
            'Shipment',
            $shipment->id,
            'Shipment ' . $shipment->tracking_number .
            ' status changed from ' . $oldStatus .
            ' to ' . $newStatus
        );

        // Notifikasi untuk Customer pemilik shipment.
        $owner = User::find($shipment->user_id);

        if ($owner) {
            $owner->notify(
                new ShipmentStatusNotification(
                    $shipment,
                    $oldStatus,
                    $newStatus
                )
            );
        }

        // Notifikasi untuk seluruh Admin dan Operator.
        $staff = User::whereIn('role', [
            'administrator',
            'operator'
        ])->get();

        foreach ($staff as $user) {
            $user->notify(
                new ShipmentStatusNotification(
                    $shipment,
                    $oldStatus,
                    $newStatus
                )
            );
        }

        return redirect()
            ->route('shipments.show', $shipment)
            ->with('success', 'Tracking status updated successfully.');
    }
}
