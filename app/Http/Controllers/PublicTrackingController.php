<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function track(Request $request)
    {
        $validated = $request->validate([
            'tracking_number' => 'required|string|max:100',
        ]);

        $shipment = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'trackingEvents.location',
        ])
        ->where('tracking_number', $validated['tracking_number'])
        ->first();

        if (!$shipment) {
            return back()
                ->withInput()
                ->with('error', 'Tracking number not found.');
        }

        return view('tracking.result', compact('shipment'));
    }
}
