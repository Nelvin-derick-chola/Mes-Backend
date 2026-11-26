<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'title' => $this->title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'og_image' => $this->og_image,

            // Settings
            'settings' => $this->settings,

            // Status
            'is_published' => (bool) $this->is_published,
            'published_at' => $this->published_at?->toISOString(),

            // URLs
            'url' => $this->url, // Using accessor from model

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'template' => new PageTemplateResource($this->whenLoaded('template')),
            // 'creator' => new UserResource($this->whenLoaded('creator')),
            // 'updater' => new UserResource($this->whenLoaded('updater')),

            // Sections (only loaded if available)
            'sections' => SectionResource::collection($this->whenLoaded('sections')),

            // Counts (only if loaded)
            'sections_count' => $this->whenCounted('sections'),

            // Formatted sections (computed attribute)
            'formatted_sections' => $this->when(
                $this->relationLoaded('sections'),
                $this->formatted_sections
            ),
        ];
    }
}