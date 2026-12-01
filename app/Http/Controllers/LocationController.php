<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::latest()->paginate(10);

        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $location = Location::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => 'Location',
            'entity_id' => $location->id,
            'description' => "Created location: {$location->name}, {$location->country}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location created successfully.');
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $location->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => 'Location',
            'entity_id' => $location->id,
            'description' => "Updated location: {$location->name}, {$location->country}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location updated successfully.');
    }

    public function destroy(Request $request, Location $location)
    {
        if (
            $location->originShipments()->exists() ||
            $location->destinationShipments()->exists() ||
            $location->trackingEvents()->exists()
        ) {
            return back()->with(
                'error',
                'Location cannot be deleted because it is being used by existing shipments.'
            );
        }

        $locationName = $location->name;
        $locationId = $location->id;
        $country = $location->country;

        $location->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => 'Location',
            'entity_id' => $locationId,
            'description' => "Deleted location: {$locationName}, {$country}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Location deleted successfully.');
    }
}
