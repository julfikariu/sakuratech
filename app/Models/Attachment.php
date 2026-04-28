<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'name', 'path', 'size',
        'type', 'uploaded_at', 'attachable_id', 'attachable_type'
    ];

    protected $appends = ['url'];

    protected $casts = [
        'uploaded_at' => 'datetime',
		'size' => 'integer',
    ];

    public function attachable()
    {
        return $this->morphTo();
    }

    // Get full URL
    public function getUrlAttribute()
    {
		return file_exists(storage_path('app/public/' . $this->path))
			? asset('storage/' . $this->path)
			: asset('img/broken.png');
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
