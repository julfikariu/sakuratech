<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class AttachmentController extends Controller
{
    public function destroy(Attachment $attachment): JsonResponse
    {
        try {
            if ($attachment->path) {
                Storage::disk('public')->delete($attachment->path);
            }

            $attachment->delete();

            return response()->json([
                'message' => 'Attachment deleted successfully',
                'type' => 'success'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete attachment',
                'type' => 'error'
            ], 500);
        }
    }

	/**
	 * Summary of download
	 * @param Attachment $attachment
	 */
	public function download(Attachment $attachment)
	{

		if ($attachment->path && Storage::disk('public')->exists($attachment->path)) {
			return Storage::disk('public')->download($attachment->path, $attachment->name);
		}

		return redirect()->back()->with('flash', [
			'message' => 'File not found',
			'type' => 'error'
		]);
	}
}
