<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    public function index()
    {
        $locations = Location::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $shipmentQuery = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
        ])
        ->whereIn('status', [
            'BOOKED',
            'PICKED_UP',
            'IN_TRANSIT',
            'DELIVERED',
        ]);

        // CUSTOMER ONLY SEES THEIR OWN SHIPMENTS
        if (Auth::user()->role === 'customer') {
            $shipmentQuery->where('user_id', Auth::id());
        }

        $shipments = $shipmentQuery->get();

        $routes = $shipments->filter(function ($shipment) {
            return $shipment->originLocation
                && $shipment->destinationLocation
                && is_numeric($shipment->originLocation->latitude)
                && is_numeric($shipment->originLocation->longitude)
                && is_numeric($shipment->destinationLocation->latitude)
                && is_numeric($shipment->destinationLocation->longitude);
        })->map(function ($shipment) {
            return [
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'carrier' => $shipment->carrier->name,

                'origin' => [
                    'name' => $shipment->originLocation->name,
                    'city' => $shipment->originLocation->city,
                    'country' => $shipment->originLocation->country,
                    'latitude' => (float) $shipment->originLocation->latitude,
                    'longitude' => (float) $shipment->originLocation->longitude,
                ],

                'destination' => [
                    'name' => $shipment->destinationLocation->name,
                    'city' => $shipment->destinationLocation->city,
                    'country' => $shipment->destinationLocation->country,
                    'latitude' => (float) $shipment->destinationLocation->latitude,
                    'longitude' => (float) $shipment->destinationLocation->longitude,
                ],
            ];
        })->values();

        return view('map.index', compact(
            'locations',
            'shipments',
            'routes'
        ));
    }
}
