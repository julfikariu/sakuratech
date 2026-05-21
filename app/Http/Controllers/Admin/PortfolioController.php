<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Portfolio\PortfolioRequest;
use App\Http\Resources\FileResource;
use App\Http\Resources\PortfolioResource;
use App\Models\Attachment;
use App\Models\Portfolio;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class PortfolioController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    public function index()
    {
        $paginator = Portfolio::withCount('attachments')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $portfolios = $paginator->through(
            fn ($portfolio) => (new PortfolioResource($portfolio))->toArray(request())
        );

        return Inertia::render('admin/portfolios/Index', [
            'portfolios' => $portfolios,
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/portfolios/Form', [
            'is_edit' => false,
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $portfolio = Portfolio::create([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'status' => (int) $request->status,
        ]);

        if ($request->hasFile('thumb')) {
            $portfolio->update([
                'thumb' => $this->storeThumb($request->file('thumb')),
            ]);
        }

        if ($request->hasFile('attachments')) {
            $portfolio->uploadFiles($request->file('attachments'));
        }

        return redirect()->back()->with('flash', [
            'message' => 'Portfolio created successfully!',
            'type' => 'success',
        ]);
    }

    public function show(Portfolio $portfolio)
    {
        $portfolio->load('attachments');

        return Inertia::render('admin/portfolios/Details', [
            'portfolio' => [
                'id' => $portfolio->id,
                'title' => $portfolio->title,
                'description' => $portfolio->description,
                'thumb_url' => $portfolio->thumb_url,
                'link' => $portfolio->link,
                'status' => $portfolio->status,
                'status_label' => $portfolio->status_label,
                'created_at' => $portfolio->created_at?->format('d M Y, h:i A'),
                'attachments' => $portfolio->attachments->map(function ($a) {
					return [
						'id' => $a->id,
						'file_name' => $a->name,
						'size' => $a->size,
						'url' => $a->url,
						'download_url' => route('attachments.download', $a->id),
					];
				})->values()->all(),
				'total_attachment_size' => $portfolio->attachments->sum('size'),
			],
        ]);
    }

    public function edit(Portfolio $portfolio)
    {
        $portfolio->load('attachments');

        return Inertia::render('admin/portfolios/Form', [
            'portfolio' => [
                'id' => $portfolio->id,
                'title' => $portfolio->title,
                'description' => $portfolio->description,
                'thumb_url' => $portfolio->thumb_url,
                'link' => $portfolio->link,
                'status' => $portfolio->status,
                'attachments' => $portfolio->attachments->map(fn ($a) => [
                    'id' => $a->id,
                    'file_name' => $a->name,
                    'url' => $a->url,
                ]),
            ],
            'is_edit' => true,
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $portfolio->update([
            'title' => $request->title,
            'description' => $request->description,
            'link' => $request->link,
            'status' => (int) $request->status,
        ]);

        if ($request->hasFile('thumb')) {
            if ($portfolio->thumb) {
                $this->imageService->deleteImage($portfolio->thumb);
            }

            $portfolio->update([
                'thumb' => $this->storeThumb($request->file('thumb')),
            ]);
        }

        $this->removeAttachments($portfolio, $request->input('removed_attachment_ids', []));

        if ($request->hasFile('attachments')) {
            $portfolio->uploadFiles($request->file('attachments'));
        }

        return redirect()->back()->with('flash', [
            'message' => 'Portfolio updated successfully!',
            'type' => 'success',
        ]);
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $portfolio->delete();

        return redirect()->back()->with('flash', [
            'message' => 'Portfolio deleted successfully!',
            'type' => 'success',
        ]);
    }

    protected function storeThumb($file): string
    {
        return $this->imageService->processAndStore(
            $file,
            'portfolios/thumbs',
            ['width' => 400, 'height' => 300]
        );
    }

    protected function removeAttachments(Portfolio $portfolio, array $ids): void
    {
        if (empty($ids)) {
            return;
        }

        $portfolio->attachments()
            ->whereIn('id', $ids)
            ->get()
            ->each(fn (Attachment $attachment) => $portfolio->deleteAttachment($attachment));
    }
}
