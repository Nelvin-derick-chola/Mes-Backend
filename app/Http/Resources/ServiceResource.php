<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'icon' => $this->icon,
            'image_url' => $this->image_url,
            'banner_image_url' => $this->banner_image_url,
            'features' => $this->features,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'is_featured' => $this->is_featured,
            'show_on_homepage' => $this->show_on_homepage,
            'show_on_services_page' => $this->show_on_services_page,
            'category' => new ServiceCategoryResource($this->whenLoaded('category')),
            'category_name' => $this->category_name,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}