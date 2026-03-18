<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Http\Resources\DocumentResource;
use Illuminate\Http\JsonResponse;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $documents = Document::with('complianceItem')->get();
        return response()->json(DocumentResource::collection($documents));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'compliance_item_id' => 'required|exists:compliance_items,id',
            'documentable_id' => 'required|integer',
            'documentable_type' => 'required|string|max:255',
            'file_path' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'expiry_date' => 'nullable|date',
            'status' => 'nullable|string|max:255',
        ]);

        $document = Document::create($validated);

        return response()->json(new DocumentResource($document), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document): JsonResponse
    {
        return response()->json(new DocumentResource($document->load('complianceItem')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(\Illuminate\Http\Request $request, Document $document): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'compliance_item_id' => 'sometimes|required|exists:compliance_items,id',
            'documentable_id' => 'sometimes|required|integer',
            'documentable_type' => 'sometimes|required|string|max:255',
            'file_path' => 'sometimes|required|string|max:255',
            'category' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'expiry_date' => 'nullable|date',
            'status' => 'nullable|string|max:255',
        ]);

        $document->update($validated);

        return response()->json(new DocumentResource($document));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document): JsonResponse
    {
        $document->delete();

        return response()->json(null, 204);
    }
}
