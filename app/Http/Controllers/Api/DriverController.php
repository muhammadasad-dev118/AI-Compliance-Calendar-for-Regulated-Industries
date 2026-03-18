<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Driver;
use App\Http\Resources\DriverResource;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $drivers = Driver::with('truck')->get();
        return response()->json(DriverResource::collection($drivers));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'license_expiry' => 'nullable|date',
            'status' => 'nullable|string|max:255',
        ]);

        $driver = Driver::create($validated);

        return response()->json(new DriverResource($driver), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Driver $driver): JsonResponse
    {
        return response()->json(new DriverResource($driver->load('truck')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, Driver $driver): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'license_expiry' => 'nullable|date',
            'status' => 'nullable|string|max:255',
        ]);

        $driver->update($validated);

        return response()->json(new DriverResource($driver));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Driver $driver): JsonResponse
    {
        $driver->delete();

        return response()->json(null, 204);
    }
}
