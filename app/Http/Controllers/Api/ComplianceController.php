<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ComplianceItem;
use App\Http\Resources\ComplianceItemResource;
use Illuminate\Http\JsonResponse;

class ComplianceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $items = ComplianceItem::all();
        return response()->json(ComplianceItemResource::collection($items));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'required_document_type' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
        ]);

        $item = ComplianceItem::create($validated);

        return response()->json(new ComplianceItemResource($item), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ComplianceItem $complianceItem): JsonResponse
    {
        return response()->json(new ComplianceItemResource($complianceItem));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, ComplianceItem $complianceItem): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'type' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'required_document_type' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
        ]);

        $complianceItem->update($validated);

        return response()->json(new ComplianceItemResource($complianceItem));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ComplianceItem $complianceItem): JsonResponse
    {
        $complianceItem->delete();

        return response()->json(null, 204);
    }
}
