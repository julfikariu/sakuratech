<?php

namespace App\Models;

use App\Services\ImageService;
use App\Traits\HasAttachments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasAttachments;

    public const STATUS_INACTIVE = 0;

    public const STATUS_ACTIVE = 1;

    protected $fillable = [
        'title',
        'description',
        'thumb',
        'link',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    protected $appends = [
        'thumb_url',
        'status_label',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Portfolio $portfolio) {
            if ($portfolio->thumb) {
                app(ImageService::class)->deleteImage($portfolio->thumb);
            }

            $portfolio->deleteAllAttachments();
        });
    }

    public function getThumbUrlAttribute(): ?string
    {
        if (! $this->thumb) {
            return null;
        }

        return Storage::disk('public')->exists($this->thumb)
            ? asset('storage/'.$this->thumb)
            : asset('img/broken.png');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === self::STATUS_ACTIVE ? 'Active' : 'Inactive';
    }
}
