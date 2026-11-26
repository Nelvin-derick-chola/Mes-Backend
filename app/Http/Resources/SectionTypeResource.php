<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'key' => $this->key,
            'name' => $this->name,
            'icon' => $this->icon,
            'description' => $this->description,

            // JSON fields
            'fields' => $this->fields,
            'settings' => $this->settings,
            'item_fields' => $this->item_fields,

            // Status
            'is_active' => (bool) $this->is_active,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'sections' => SectionResource::collection($this->whenLoaded('sections')),

            // Counts (only if loaded)
            'sections_count' => $this->whenCounted('sections'),
        ];
    }
}