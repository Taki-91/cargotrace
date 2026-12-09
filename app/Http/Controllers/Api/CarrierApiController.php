<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierApiController extends Controller
{
    public function index()
    {
        $carriers = Carrier::latest()->paginate(10);

        return response()->json($carriers);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:carriers,code',
            'contact_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'website' => 'nullable|url|max:255',
            'service_type' => [
                'nullable',
                Rule::in([
                    'air',
                    'sea',
                    'land',
                    'express',
                    'multimodal',
                ]),
            ],
            'is_active' => 'sometimes|boolean',
        ]);

        $carrier = Carrier::create($validated);

        return response()->json([
            'message' => 'Carrier created successfully.',
            'carrier' => $carrier,
        ], 201);
    }
}
