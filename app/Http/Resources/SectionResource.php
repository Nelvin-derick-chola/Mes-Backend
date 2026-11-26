<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'page_id' => $this->page_id,
            'section_type_id' => $this->section_type_id,
            'key' => $this->key,
            'name' => $this->name,
            'type' => $this->type,
            'order' => (int) $this->order,
            'is_active' => (bool) $this->is_active,

            // Settings & Content
            'settings' => $this->settings,
            'content' => $this->content,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'page' => new PageResource($this->whenLoaded('page')),
            'section_type' => new SectionTypeResource($this->whenLoaded('sectionType')),
            'items' => SectionItemResource::collection($this->whenLoaded('items')),

            // Counts (only if loaded)
            'items_count' => $this->whenCounted('items'),
        ];
    }
}