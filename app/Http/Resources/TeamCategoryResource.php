<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'show_on_homepage' => $this->show_on_homepage,
            'team_members_count' => $this->team_members_count ?? $this->teamMembers()->count(),
            'team_members' => TeamMemberResource::collection($this->whenLoaded('teamMembers')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}