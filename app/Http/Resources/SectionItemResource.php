<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionItemResource extends JsonResource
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
            'section_id' => $this->section_id,
            'key' => $this->key,
            'name' => $this->name,
            'type' => $this->type,
            'order' => (int) $this->order,

            // Content
            'value' => $this->value,
            'text' => $this->text,

            // Settings
            'settings' => $this->settings,

            // Computed attributes from settings
            'is_active' => (bool) $this->is_active,
            'position' => $this->position,
            'rating' => $this->rating,
            'avatar' => $this->avatar,
            'icon' => $this->icon,
            'question' => $this->question,
            'answer' => $this->answer,
            'description' => $this->description,
            'content' => $this->content,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Relationships (only loaded if available)
            'section' => new SectionResource($this->whenLoaded('section')),
        ];
    }
}