<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    //Transform the resource into an array.
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'key' => $this->key,
            'value' => $this->value,               // Raw string value (as stored)
            'typed_value' => $this->typed_value,   //Typed value (bool, int, array, etc.)
            'group' => $this->group,
            'type' => $this->type,
            'is_public' => (bool) $this->is_public,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}