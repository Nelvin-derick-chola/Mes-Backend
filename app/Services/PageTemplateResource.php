<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageTemplateResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,

            // Settings
            'settings' => $this->settings,

            // Status
            'is_active' => (bool) $this->is_active,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'pages' => PageResource::collection($this->whenLoaded('pages')),

            // Counts (only if loaded)
            'pages_count' => $this->whenCounted('pages'),
        ];
    }
}