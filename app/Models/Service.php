<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\ImageService;

class Service extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'icon',
        'thumbnail',
        'sort_order',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'thumbnail_url',
        'icon_url',
        'status_label',
        'featured_label',
    ];

    protected static function booted(): void
    {
        // Auto-generate slug from title and ensure uniqueness
        static::saving(function (Service $service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            } else {
                $service->slug = Str::slug($service->slug);
            }

            $originalSlug = $service->slug;
            $count = 1;
            while (static::where('slug', $service->slug)->where('id', '!=', $service->id)->exists()) {
                $service->slug = $originalSlug . '-' . $count++;
            }
        });

        // Delete images when the model is deleted
        static::deleting(function (Service $service) {
            if ($service->thumbnail) {
                app(ImageService::class)->deleteImage($service->thumbnail);
            }
            if ($service->icon) {
                app(ImageService::class)->deleteImage($service->icon);
            }
        });
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail) {
            return null;
        }

        return Storage::disk('public')->exists($this->thumbnail)
            ? asset('storage/' . $this->thumbnail)
            : asset('img/broken.png');
    }

    public function getIconUrlAttribute(): ?string
    {
        if (!$this->icon) {
            return null;
        }

        // If it looks like a file path, return storage URL
        if (str_starts_with($this->icon, 'services/') || str_contains($this->icon, '.')) {
            return Storage::disk('public')->exists($this->icon)
                ? asset('storage/' . $this->icon)
                : asset('img/broken.png');
        }

        // Otherwise return the raw lucide icon string
        return $this->icon;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status ? 'Active' : 'Inactive';
    }

    public function getFeaturedLabelAttribute(): string
    {
        return $this->is_featured ? 'Featured' : 'Standard';
    }
}
