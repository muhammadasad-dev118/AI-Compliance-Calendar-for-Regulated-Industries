<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'tags' => $this->tags,
            'status' => $this->status,
            'expiry_date' => $this->expiry_date,
            'file_path' => $this->file_path,
            'ai_processing_status' => $this->ai_processing_status,
            'ai_metadata' => $this->ai_metadata,
            'compliance_item' => new ComplianceItemResource($this->whenLoaded('complianceItem')),
            'documentable_id' => $this->documentable_id,
            'documentable_type' => $this->documentable_type,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
