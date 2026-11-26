<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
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
            'email' => $this->email,
            'position' => $this->position,
            'company' => $this->company,

            // Content
            'content' => $this->content,

            // Rating
            'rating' => (int) $this->rating,
            'rating_stars' => $this->rating_stars, // Accessor

            // Avatar
            'avatar_url' => $this->avatar_url,

            // Status
            'is_active' => (bool) $this->is_active,
            'is_featured' => (bool) $this->is_featured,
            'is_verified' => (bool) $this->is_verified,
            'is_verified_human' => $this->is_verified_human, // Accessor

            // Verification
            'verified_at' => $this->verified_at?->toISOString(),
            'verification_method' => $this->verification_method,

            // Order
            'sort_order' => (int) $this->sort_order,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            //'verifier' => new UserResource($this->whenLoaded('verifier')),

            // Excerpt (shortened content)
            'excerpt' => $this->when($this->content, $this->excerpt),
        ];
    }
}