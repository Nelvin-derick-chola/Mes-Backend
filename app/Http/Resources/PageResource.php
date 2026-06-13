<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'slug' => $this->slug,
            'name' => $this->name,
            'title' => $this->title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'og_image' => $this->og_image ? asset('storage/' . $this->og_image) : null,
            'template' => new PageTemplateResource($this->whenLoaded('template')),
            'sections' => SectionResource::collection($this->whenLoaded('sections')),
            'settings' => $this->settings,
            'is_published' => $this->is_published,
            'published_at' => $this->published_at?->toISOString(),
            'url' => $this->url,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}