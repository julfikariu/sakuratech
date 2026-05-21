<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'service_id' => $this->service_id,
            'service' => $this->when($this->relationLoaded('service'), fn () => [
                'id' => $this->service?->id,
                'title' => $this->service?->title,
            ]),
            'source' => $this->source,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->format('d M Y, h:i A'),
            'updated_at' => $this->updated_at?->format('d M Y, h:i A'),
        ];
    }
}
