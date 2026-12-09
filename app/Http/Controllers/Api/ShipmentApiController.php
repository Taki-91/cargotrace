<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Helpers\AuditLogger;
use App\Notifications\ShipmentCreatedNotification;
use App\Notifications\ShipmentStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShipmentApiController extends Controller
{
    private const CURRENCIES = [
        'IDR', 'USD', 'EUR', 'GBP', 'SGD', 'JPY', 'CNY',
    ];

    // Menampilkan daftar shipment.
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => [
                'nullable',
                Rule::in([
                    'CREATED',
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELIVERED',
                ]),
            ],
            'carrier_id' => 'nullable|exists:carriers,id',
        ]);

        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
        ])->latest();

        if ($request->user()->role === 'customer') {
            $query->where('user_id', $request->user()->id);
        }

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%");
            });
        }

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['carrier_id'])) {
            $query->where('carrier_id', $validated['carrier_id']);
        }

        $shipments = $query->paginate(10);

        $shipments->through(function ($shipment) {
            return $this->formatShipment($shipment);
        });

        return response()->json($shipments);
    }

    // Menampilkan detail shipment.
    public function show(Request $request, Shipment $shipment)
    {
        $this->authorizeShipment($request, $shipment);

        $shipment->load([
            'carrier',
            'originLocation',
            'destinationLocation',
            'trackingEvents.location',
            'items',
        ]);

        return response()->json([
            'shipment' => $this->formatShipment($shipment, true),
        ]);
    }

    // Membuat shipment baru.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],
            'carrier_id' => 'required|exists:carriers,id',
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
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

        $shipment = DB::transaction(function () use (
            $validated,
            $request
        ) {
            $validated['tracking_number'] =
                'CT-' . strtoupper(Str::random(12));

            $validated['status'] = 'CREATED';

            $shipment = Shipment::create($validated);

            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'location_id' => $shipment->origin_location_id,
                'status' => 'CREATED',
                'description' => 'Shipment has been created.',
                'event_time' => now(),
                'recorded_by' => (string) $request->user()->id,
            ]);

            AuditLogger::log(
                'CREATE',
                'Shipment',
                $shipment->id,
                'Created shipment ' . $shipment->tracking_number
            );

            return $shipment;
        });

        // Notifikasi untuk administrator dan operator.
        $staff = User::whereIn('role', [
            'administrator',
            'operator',
        ])->get();

        foreach ($staff as $user) {
            $user->notify(
                new ShipmentCreatedNotification($shipment)
            );
        }

        // Notifikasi untuk customer pemilik shipment.
        $owner = User::find($shipment->user_id);

        if ($owner) {
            $owner->notify(
                new ShipmentCreatedNotification($shipment)
            );
        }

        $shipment->load([
            'carrier',
            'originLocation',
            'destinationLocation',
        ]);

        return response()->json([
            'message' => 'Shipment created successfully.',
            'shipment' => $this->formatShipment($shipment),
        ], 201);
    }

    // Memperbarui informasi shipment.
    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'customer'),
            ],
            'carrier_id' => 'required|exists:carriers,id',
            'origin_location_id' => 'required|exists:locations,id',
            'destination_location_id' => [
                'required',
                'different:origin_location_id',
                'exists:locations,id',
            ],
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

        DB::transaction(function () use (
            $shipment,
            $validated
        ) {
            $shipment->update($validated);

            AuditLogger::log(
                'UPDATE',
                'Shipment',
                $shipment->id,
                'Updated shipment ' . $shipment->tracking_number
            );
        });

        $shipment->refresh()->load([
            'carrier',
            'originLocation',
            'destinationLocation',
        ]);

        return response()->json([
            'message' => 'Shipment updated successfully.',
            'shipment' => $this->formatShipment($shipment),
        ]);
    }

    // Menghapus shipment.
    public function destroy(Shipment $shipment)
    {
        $trackingNumber = $shipment->tracking_number;
        $shipmentId = $shipment->id;

        DB::transaction(function () use (
            $shipment,
            $trackingNumber,
            $shipmentId
        ) {
            AuditLogger::log(
                'DELETE',
                'Shipment',
                $shipmentId,
                'Deleted shipment ' . $trackingNumber
            );

            $shipment->delete();
        });

        return response()->json([
            'message' => 'Shipment deleted successfully.',
            'tracking_number' => $trackingNumber,
        ]);
    }

    // Menampilkan riwayat tracking.
    public function tracking(Request $request, Shipment $shipment)
    {
        $this->authorizeShipment($request, $shipment);

        $events = $shipment->trackingEvents()
            ->with('location')
            ->latest('event_time')
            ->paginate(10);

        return response()->json($events);
    }

    // Menambahkan tracking event dan memperbarui status.
    public function storeTracking(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'BOOKED',
                    'PICKED_UP',
                    'IN_TRANSIT',
                    'DELIVERED',
                ]),
            ],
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

        $oldStatus = null;
        $newStatus = $validated['status'];

        $shipment = DB::transaction(function () use (
            $shipment,
            $validated,
            $newStatus,
            $allowedTransitions,
            $request,
            &$oldStatus
        ) {
            $lockedShipment = Shipment::whereKey($shipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedShipment->status;

            if (!in_array(
                $newStatus,
                $allowedTransitions[$oldStatus] ?? []
            )) {
                throw ValidationException::withMessages([
                    'status' => [
                        'Invalid shipment status transition.',
                    ],
                ]);
            }

            $lockedShipment->update([
                'status' => $newStatus,
                'actual_delivery_at' => $newStatus === 'DELIVERED'
                    ? now()
                    : $lockedShipment->actual_delivery_at,
            ]);

            TrackingEvent::create([
                'shipment_id' => $lockedShipment->id,
                'location_id' => $validated['location_id'],
                'status' => $newStatus,
                'description' => $validated['description'],
                'event_time' => now(),
                'recorded_by' => (string) $request->user()->id,
            ]);

            AuditLogger::log(
                'UPDATE_STATUS',
                'Shipment',
                $lockedShipment->id,
                'Shipment ' . $lockedShipment->tracking_number .
                ' status changed from ' . $oldStatus .
                ' to ' . $newStatus
            );

            return $lockedShipment->fresh();
        });

        // Notifikasi untuk customer pemilik shipment.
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

        // Notifikasi untuk administrator dan operator.
        $staff = User::whereIn('role', [
            'administrator',
            'operator',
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

        return response()->json([
            'message' => 'Tracking status updated successfully.',
            'shipment' => [
                'id' => $shipment->id,
                'tracking_number' => $shipment->tracking_number,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'actual_delivery_at' => $shipment->actual_delivery_at,
            ],
        ]);
    }

    // Memeriksa hak akses customer.
    private function authorizeShipment(
        Request $request,
        Shipment $shipment
    ): void {
        if (
            $request->user()->role === 'customer' &&
            (int) $shipment->user_id !== (int) $request->user()->id
        ) {
            abort(403, 'You are not authorized to access this shipment.');
        }
    }

    // Menyusun format JSON shipment.
    private function formatShipment(
        Shipment $shipment,
        bool $includeDetails = false
    ): array {
        $data = [
            'id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'recipient_name' => $shipment->recipient_name,
            'recipient_phone' => $shipment->recipient_phone,
            'recipient_address' => $shipment->recipient_address,
            'status' => $shipment->status,
            'shipping_cost' => $shipment->shipping_cost,
            'currency_code' => $shipment->currency_code,
            'weight' => $shipment->weight,
            'estimated_delivery_at' => $shipment->estimated_delivery_at,
            'actual_delivery_at' => $shipment->actual_delivery_at,

            'carrier' => $shipment->carrier ? [
                'id' => $shipment->carrier->id,
                'name' => $shipment->carrier->name,
                'code' => $shipment->carrier->code,
                'service_type' => $shipment->carrier->service_type,
            ] : null,

            'origin_location' => $shipment->originLocation ? [
                'id' => $shipment->originLocation->id,
                'name' => $shipment->originLocation->name,
                'city' => $shipment->originLocation->city,
                'country' => $shipment->originLocation->country,
                'latitude' => $shipment->originLocation->latitude,
                'longitude' => $shipment->originLocation->longitude,
            ] : null,

            'destination_location' => $shipment->destinationLocation ? [
                'id' => $shipment->destinationLocation->id,
                'name' => $shipment->destinationLocation->name,
                'city' => $shipment->destinationLocation->city,
                'country' => $shipment->destinationLocation->country,
                'latitude' => $shipment->destinationLocation->latitude,
                'longitude' => $shipment->destinationLocation->longitude,
            ] : null,
        ];

        if ($includeDetails) {
            $data['tracking_events'] = $shipment->trackingEvents
                ->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'status' => $event->status,
                        'description' => $event->description,
                        'event_time' => $event->event_time,
                        'location' => $event->location ? [
                            'id' => $event->location->id,
                            'name' => $event->location->name,
                            'city' => $event->location->city,
                            'country' => $event->location->country,
                        ] : null,
                    ];
                });

            $data['items'] = $shipment->items
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'item_name' => $item->item_name,
                        'quantity' => $item->quantity,
                        'weight' => $item->weight,
                    ];
                });
        }

        return $data;
    }
}
