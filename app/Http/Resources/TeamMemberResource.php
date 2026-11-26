<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'name' => $this->name,
            'position' => $this->position,
            'bio' => $this->bio,

            // Contact info
            'email' => $this->email,
            'phone' => $this->phone,

            // Media
            'photo_url' => $this->photo_url,

            // Category (only loaded when available)
            'category' => new TeamCategoryResource($this->whenLoaded('category')),
            'category_id' => $this->category_id,
            'category_name' => $this->category?->name,

            // Social links (structured)
            'social_links' => $this->social_links,
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'linkedin' => $this->linkedin,
            'instagram' => $this->instagram,

            // Order & status
            'order' => (int) $this->order,
            'is_active' => (bool) $this->is_active,
            'is_featured' => (bool) $this->is_featured,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}