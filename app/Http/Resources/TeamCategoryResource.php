<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamCategoryResource extends JsonResource
{
    //Transform the resource into an array.
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,

            // Order & status
            'order' => (int) $this->order,
            'is_active' => (bool) $this->is_active,
            'show_on_homepage' => (bool) $this->show_on_homepage,

            // Counts (only when loaded with withCount)
            'team_members_count' => $this->whenCounted('teamMembers'),

            // Relationship (only when loaded)
            'team_members' => TeamMemberResource::collection($this->whenLoaded('teamMembers')),

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}