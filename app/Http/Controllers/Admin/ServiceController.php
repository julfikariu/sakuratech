<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Service\ServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $paginator = Service::orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $services = $paginator->through(
            fn ($service) => (new ServiceResource($service))->toArray(request())
        );

        return Inertia::render('admin/services/Index', [
            'services' => $services,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('admin/services/Form', [
            'is_edit' => false,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::create([
            'title' => $request->title,
            'slug' => $request->slug ? \Illuminate\Support\Str::slug($request->slug) : null,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 0,
            'is_featured' => (bool)$request->is_featured,
            'status' => (bool)$request->status,
        ]);

        if ($request->hasFile('thumbnail')) {
            $service->update([
                'thumbnail' => $this->storeThumbnail($request->file('thumbnail')),
            ]);
        }

        if ($request->hasFile('icon')) {
            $service->update([
                'icon' => $this->storeIcon($request->file('icon')),
            ]);
        } elseif ($request->filled('icon')) {
            $service->update([
                'icon' => $request->icon,
            ]);
        }

        return redirect()->back()->with('flash', [
            'message' => 'Service created successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return Inertia::render('admin/services/Details', [
            'service' => (new ServiceResource($service))->toArray(request()),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return Inertia::render('admin/services/Form', [
            'service' => (new ServiceResource($service))->toArray(request()),
            'is_edit' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update([
            'title' => $request->title,
            'slug' => $request->slug ? \Illuminate\Support\Str::slug($request->slug) : null,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'sort_order' => $request->sort_order ?? 0,
            'is_featured' => (bool)$request->is_featured,
            'status' => (bool)$request->status,
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($service->thumbnail) {
                $this->imageService->deleteImage($service->thumbnail);
            }

            $service->update([
                'thumbnail' => $this->storeThumbnail($request->file('thumbnail')),
            ]);
        }

        if ($request->hasFile('icon')) {
            if ($service->icon) {
                $this->imageService->deleteImage($service->icon);
            }

            $service->update([
                'icon' => $this->storeIcon($request->file('icon')),
            ]);
        } elseif ($request->filled('icon')) {
            if ($service->icon && (str_starts_with($service->icon, 'services/') || str_contains($service->icon, '.'))) {
                $this->imageService->deleteImage($service->icon);
            }
            $service->update([
                'icon' => $request->icon,
            ]);
        }

        return redirect()->back()->with('flash', [
            'message' => 'Service updated successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()->back()->with('flash', [
            'message' => 'Service deleted successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Toggle status.
     */
    public function toggleStatus(Service $service): RedirectResponse
    {
        $service->update(['status' => !$service->status]);

        return redirect()->back()->with('flash', [
            'message' => 'Service status updated successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured(Service $service): RedirectResponse
    {
        $service->update(['is_featured' => !$service->is_featured]);

        return redirect()->back()->with('flash', [
            'message' => 'Service featured status updated successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Reorder services.
     */
    public function reorder(Request $request): RedirectResponse
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'direction' => 'required|in:up,down',
        ]);

        // Re-sequence all services to ensure distinct sequential sort_orders
        $services = Service::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        foreach ($services as $index => $item) {
            $item->sort_order = $index;
            $item->saveQuietly();
        }

        $service = Service::findOrFail($request->service_id);
        $direction = $request->direction;

        if ($direction === 'up') {
            $previous = Service::where('sort_order', '<', $service->sort_order)
                ->orderBy('sort_order', 'desc')
                ->first();
            if ($previous) {
                $temp = $service->sort_order;
                $service->update(['sort_order' => $previous->sort_order]);
                $previous->update(['sort_order' => $temp]);
            }
        } else {
            $next = Service::where('sort_order', '>', $service->sort_order)
                ->orderBy('sort_order', 'asc')
                ->first();
            if ($next) {
                $temp = $service->sort_order;
                $service->update(['sort_order' => $next->sort_order]);
                $next->update(['sort_order' => $temp]);
            }
        }

        return redirect()->back()->with('flash', [
            'message' => 'Service order updated successfully!',
            'type' => 'success',
        ]);
    }

    /**
     * Helper to store and resize thumbnail.
     */
    protected function storeThumbnail($file): string
    {
        return $this->imageService->processAndStore(
            $file,
            'services/thumbnails',
            ['width' => 600, 'height' => 400]
        );
    }

    /**
     * Helper to store and resize icon.
     */
    protected function storeIcon($file): string
    {
        return $this->imageService->processAndStore(
            $file,
            'services/icons',
            ['width' => 100, 'height' => 100]
        );
    }
}
