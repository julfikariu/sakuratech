<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'icon' => $this->icon,
            'icon_url' => $this->icon_url,
            'thumbnail' => $this->thumbnail,
            'thumbnail_url' => $this->thumbnail_url,
            'sort_order' => $this->sort_order,
            'is_featured' => (bool)$this->is_featured,
            'featured_label' => $this->featured_label,
            'status' => (bool)$this->status,
            'status_label' => $this->status_label,
            'created_at' => $this->created_at?->format('d M Y, h:i A'),
        ];
    }
}
