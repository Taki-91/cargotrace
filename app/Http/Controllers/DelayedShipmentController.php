<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class DelayedShipmentController extends Controller
{
    public function index()
    {
        $query = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
        ])
        ->whereNotNull('estimated_delivery_at')
        ->where('estimated_delivery_at', '<', now())
        ->where('status', '!=', 'DELIVERED');

        // CUSTOMER ONLY SEES THEIR OWN DELAYED SHIPMENTS
        if (Auth::user()->role === 'customer') {
            $query->where('user_id', Auth::id());
        }

        $shipments = $query
            ->latest('estimated_delivery_at')
            ->paginate(10);

        return view('shipments.delayed', compact('shipments'));
    }
}
