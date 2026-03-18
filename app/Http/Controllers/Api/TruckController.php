<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Truck;
use App\Http\Resources\TruckResource;
use Illuminate\Http\JsonResponse;

class TruckController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $trucks = Truck::with('driver')->get();
        return response()->json(TruckResource::collection($trucks));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'unit_number' => 'required|string|max:255',
            'vin' => 'required|string|max:255',
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'license_plate' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);

        $truck = Truck::create($validated);

        return response()->json(new TruckResource($truck), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Truck $truck): JsonResponse
    {
        return response()->json(new TruckResource($truck->load('driver')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, Truck $truck): JsonResponse
    {
        $validated = $request->validate([
            'unit_number' => 'sometimes|required|string|max:255',
            'vin' => 'sometimes|required|string|max:255',
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer',
            'license_plate' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'driver_id' => 'nullable|exists:drivers,id',
        ]);

        $truck->update($validated);

        return response()->json(new TruckResource($truck));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Truck $truck): JsonResponse
    {
        $truck->delete();

        return response()->json(null, 204);
    }
}
