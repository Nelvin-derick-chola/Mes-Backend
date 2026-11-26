<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'read_at' => $this->read_at?->toISOString(),
            'replied_at' => $this->replied_at?->toISOString(),
            'is_read' => $this->isRead(),
            'is_replied' => $this->isReplied(),
            'notes' => $this->notes,
            'ip_address' => $this->when($request->user()?->role === 'admin', $this->ip_address),
            'user_agent' => $this->when($request->user()?->role === 'admin', $this->user_agent),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}