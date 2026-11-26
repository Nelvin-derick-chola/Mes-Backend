<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceCategoryResource extends JsonResource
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

            // Media & Styling
            'icon' => $this->icon,
            'icon_url' => $this->icon_url, // Accessor
            'color' => $this->color,

            // Status
            'is_active' => (bool) $this->is_active,
            'show_on_homepage' => (bool) $this->show_on_homepage,

            // Order
            'sort_order' => (int) $this->sort_order,

            // Metadata
            'meta_data' => $this->meta_data,

            // Counts (only if loaded)
            'services_count' => $this->whenCounted('services'),

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'services' => ServiceResource::collection($this->whenLoaded('services')),
        ];
    }
}