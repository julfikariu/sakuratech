<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Lead\LeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class LeadController extends Controller
{
    public function index()
    {
        $paginator = Lead::with('service')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $leads = $paginator->through(
            fn ($lead) => (new LeadResource($lead))->toArray(request())
        );

        return Inertia::render('admin/leads/Index', [
            'leads' => $leads,
        ]);
    }

    public function show(Lead $lead)
    {
        $lead->load('service');

        return Inertia::render('admin/leads/Details', [
            'lead' => [
                'id' => $lead->id,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'subject' => $lead->subject,
                'message' => $lead->message,
                'service_id' => $lead->service_id,
                'service' => $lead->service ? [
                    'id' => $lead->service->id,
                    'title' => $lead->service->title,
                ] : null,
                'source' => $lead->source,
                'status' => $lead->status,
                'status_label' => $lead->status_label,
                'notes' => $lead->notes,
                'created_at' => $lead->created_at?->format('d M Y, h:i A'),
                'updated_at' => $lead->updated_at?->format('d M Y, h:i A'),
            ],
        ]);
    }

    public function update(LeadRequest $request, Lead $lead): RedirectResponse
    {
        $lead->update([
            'status' => $request->status,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('flash', [
            'message' => 'Lead updated successfully!',
            'type' => 'success',
        ]);
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->back()->with('flash', [
            'message' => 'Lead deleted successfully!',
            'type' => 'success',
        ]);
    }
}
