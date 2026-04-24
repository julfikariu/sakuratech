<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'path'        => $this->path,
            'size'        => $this->formatFileSize($this->size),
            'type'        => $this->type,
            'uploaded_at' => $this->uploaded_at->format('d M Y'),
            'uploaded_by' => $this->uploadedBy?->name ?? 'System',
        ];
    }

    /**
     * Convert bytes to human-readable format (KB, MB, etc.)
     */
    private function formatFileSize($bytes): string
    {
        if ($bytes <= 0) return '0B';

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = floor(log($bytes, 1024));

        return number_format($bytes / pow(1024, $i), 2) . $units[$i];
    }
}
