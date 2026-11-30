<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
        ])->latest();

        // Customer hanya melihat pengiriman miliknya.
        if ($request->user()->role === 'customer') {
            $query->where('user_id', $request->user()->id);
        }

        $shipments = $query->paginate(10);

        // Batasi data yang dikirim melalui API.
        $shipments->through(function ($shipment) {
            return $this->formatShipment($shipment);
        });

        return response()->json($shipments);
    }

    public function show(Request $request, Shipment $shipment)
    {
        // Customer tidak boleh melihat pengiriman orang lain.
        if (
            $request->user()->role === 'customer' &&
            $shipment->user_id !== $request->user()->id
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pengiriman ini.',
            ], 403);
        }

        $shipment->load([
            'carrier',
            'originLocation',
            'destinationLocation',
            'trackingEvents',
            'items',
        ]);

        return response()->json([
            'shipment' => $this->formatShipment($shipment, true),
        ]);
    }

    private function formatShipment($shipment, $includeDetails = false)
    {
        $data = [
            'id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number,
            'recipient_name' => $shipment->recipient_name,
            'status' => $shipment->status,
            'shipping_cost' => $shipment->shipping_cost,
            'weight' => $shipment->weight,
            'estimated_delivery_at' => $shipment->estimated_delivery_at,
            'actual_delivery_at' => $shipment->actual_delivery_at,

            'carrier' => [
                'id' => $shipment->carrier->id,
                'name' => $shipment->carrier->name,
                'code' => $shipment->carrier->code,
                'service_type' => $shipment->carrier->service_type,
            ],

            'origin_location' => [
                'id' => $shipment->originLocation->id,
                'name' => $shipment->originLocation->name,
                'city' => $shipment->originLocation->city,
                'country' => $shipment->originLocation->country,
                'latitude' => $shipment->originLocation->latitude,
                'longitude' => $shipment->originLocation->longitude,
            ],

            'destination_location' => [
                'id' => $shipment->destinationLocation->id,
                'name' => $shipment->destinationLocation->name,
                'city' => $shipment->destinationLocation->city,
                'country' => $shipment->destinationLocation->country,
                'latitude' => $shipment->destinationLocation->latitude,
                'longitude' => $shipment->destinationLocation->longitude,
            ],
        ];

        if ($includeDetails) {
            $data['tracking_events'] = $shipment->trackingEvents
                ->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'status' => $event->status,
                        'description' => $event->description,
                        'event_time' => $event->event_time,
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
