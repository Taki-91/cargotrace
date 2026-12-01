<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class CarrierController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:1,0',
        ]);

        $query = Carrier::query();

        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('code', 'LIKE', "%{$search}%");
            });
        }

        if (isset($validated['status'])) {
            $query->where('is_active', $validated['status']);
        }

        $carriers = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('carriers.index', compact('carriers'));
    }

    public function create()
    {
        return view('carriers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:carriers,code',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'website' => 'nullable|url|max:255',
            'service_type' => 'nullable|string|max:100',
            'is_active' => 'required|boolean',
        ]);

        $carrier = Carrier::create($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'entity_type' => 'Carrier',
            'entity_id' => $carrier->id,
            'description' => "Created carrier: {$carrier->name} ({$carrier->code})",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier created successfully.');
    }

    public function edit(Carrier $carrier)
    {
        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:carriers,code,' . $carrier->id,
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'website' => 'nullable|url|max:255',
            'service_type' => 'nullable|string|max:100',
            'is_active' => 'required|boolean',
        ]);

        $carrier->update($validated);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'entity_type' => 'Carrier',
            'entity_id' => $carrier->id,
            'description' => "Updated carrier: {$carrier->name} ({$carrier->code})",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier updated successfully.');
    }

    public function destroy(Request $request, Carrier $carrier)
    {
        if ($carrier->shipments()->exists()) {
            return back()->with(
                'error',
                'Carrier cannot be deleted because it has existing shipments.'
            );
        }

        $carrierName = $carrier->name;
        $carrierId = $carrier->id;
        $carrierCode = $carrier->code;

        $carrier->delete();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'entity_type' => 'Carrier',
            'entity_id' => $carrierId,
            'description' => "Deleted carrier: {$carrierName} ({$carrierCode})",
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('carriers.index')
            ->with('success', 'Carrier deleted successfully.');
    }
}
