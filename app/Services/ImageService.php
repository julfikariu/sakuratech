<?php

namespace App\Services;

use Spatie\Image\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Image\Enums\Fit;

class ImageService
{
    public function processAndStore($file, $directory, $options = [])
    {
        $defaults = [
            'width' => 300,
            'height' => 300,
            'fit' => Fit::Contain,
            'quality' => 85,
            'optimize' => true,
        ];

        $options = array_merge($defaults, $options);

        $extension = $file->getClientOriginalExtension();
        $filename = Str::random(20) . '.' . $extension;
        $path = $directory . '/' . $filename;
        $fullPath = storage_path('app/public/' . $path);

		// Ensure the directory exists
        Storage::disk('public')->makeDirectory($directory);

        try {
			 // Load from temporary path and save directly to final location
            $image = Image::load($file->getRealPath());

            // Apply fit method
			// Smart resizing - only if larger
			$width = $image->getWidth();
			$height = $image->getHeight();

			if ($width > 300 || $height > 300) {
				$image->fit($options['fit'], $options['width'], $options['height']);
			}

            // Set quality
            $image->quality($options['quality']);

            // Optimize if requested
            if ($options['optimize']) {
                $image->optimize();
            }

            $image->save($fullPath);

            return $path;

        } catch (\Exception $e) {
            Log::error('ImageService Error: ' . $e->getMessage());

            // Fallback to original
            return $file->storeAs($directory, $filename, 'public');
        }
    }

    public function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }
}
