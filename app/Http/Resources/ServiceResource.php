<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
     //Transform the resource into an array.
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,

            // Descriptions
            'short_description' => $this->short_description,
            'description' => $this->description,

            // Media & Icons
            'icon' => $this->icon,
            'image_url' => $this->image_url,
            'banner_image_url' => $this->banner_image_url,

            // Features & Order
            'features' => $this->features,
            'sort_order' => (int) $this->sort_order,

            // Status flags (cast to boolean)
            'is_active' => (bool) $this->is_active,
            'is_featured' => (bool) $this->is_featured,
            'is_express' => (bool) $this->is_express,
            'show_on_homepage' => (bool) $this->show_on_homepage,
            'show_on_services_page' => (bool) $this->show_on_services_page,

            // Category (only loaded when available)
            'category' => new ServiceCategoryResource($this->whenLoaded('category')),
            'category_name' => $this->category_name,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}