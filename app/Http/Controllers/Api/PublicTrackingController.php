<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;

class PublicTrackingController extends Controller
{
    public function track($trackingNumber)
    {
        $shipment = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'trackingEvents.location',
        ])
        ->where('tracking_number', $trackingNumber)
        ->first();

        if (!$shipment) {
            return response()->json([
                'message' => 'Nomor tracking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Tracking berhasil ditemukan.',
            'shipment' => [
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'weight' => $shipment->weight,
                'estimated_delivery_at' => $shipment->estimated_delivery_at,
                'actual_delivery_at' => $shipment->actual_delivery_at,

                'carrier' => [
                    'name' => $shipment->carrier->name,
                    'code' => $shipment->carrier->code,
                    'service_type' => $shipment->carrier->service_type,
                ],

                'origin' => [
                    'name' => $shipment->originLocation->name,
                    'city' => $shipment->originLocation->city,
                    'country' => $shipment->originLocation->country,
                ],

                'destination' => [
                    'name' => $shipment->destinationLocation->name,
                    'city' => $shipment->destinationLocation->city,
                    'country' => $shipment->destinationLocation->country,
                ],

                'tracking_events' => $shipment->trackingEvents
                    ->sortBy('event_time')
                    ->values()
                    ->map(function ($event) {
                        return [
                            'status' => $event->status,
                            'description' => $event->description,
                            'location' => $event->location
                                ? $event->location->name
                                : null,
                            'event_time' => $event->event_time,
                        ];
                    }),
            ],
        ]);
    }
}
