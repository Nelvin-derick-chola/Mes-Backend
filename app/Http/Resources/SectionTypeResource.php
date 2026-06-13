<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'key' => $this->key,
            'name' => $this->name,
            'description' => $this->description,
            'component' => $this->component,
            'default_settings' => $this->default_settings,
            'allowed_fields' => $this->allowed_fields,
            'is_active' => $this->is_active,
        ];
    }
}