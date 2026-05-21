<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    /**
     * Display a listing of active services.
     *
     * GET /services
     */
    public function index(): AnonymousResourceCollection
    {
        $services = Service::where('status', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return ServiceResource::collection($services);
    }

    /**
     * Display a listing of active featured services.
     *
     * GET /services/featured
     */
    public function featured(): AnonymousResourceCollection
    {
        $featured = Service::where('status', true)
            ->where('is_featured', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return ServiceResource::collection($featured);
    }

    /**
     * Display the specified active service by slug.
     *
     * GET /services/{slug}
     */
    public function show(string $slug): ServiceResource
    {
        $service = Service::where('status', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return new ServiceResource($service);
    }
}
