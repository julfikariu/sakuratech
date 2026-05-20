<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'thumb' => $this->thumb,
            'thumb_url' => $this->thumb_url,
            'link' => $this->link,
            'status' => $this->status,
            'status_label' => $this->status_label,
            'attachments_count' => $this->whenCounted('attachments'),
            'created_at' => $this->created_at?->format('d M Y, h:i A'),
        ];
    }
}
