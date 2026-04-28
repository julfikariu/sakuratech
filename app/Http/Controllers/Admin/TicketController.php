<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Ticket;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Ticket\TicketRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class TicketController extends Controller
{
     use AuthorizesRequests;

    public function index()
    {
        $paginator = Ticket::with(['client', 'project', 'assignedTo', 'creator'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $paginator->getCollection()->transform(function ($ticket) {
            return [
                'id' => $ticket->id,
                'title' => $ticket->title,
                'priority' => $ticket->priority,
                'status' => $ticket->status,
                'assignee_name' => $ticket->assignedTo?->name ?? 'Unassigned',
                'context_name' => $ticket->project?->title ?? $ticket->client?->company_name ?? 'N/A',
                'context_type' => $ticket->project_id ? 'Project' : 'Client',
                'created_at' => $ticket->created_at?->format('d M Y, h:i A'),
            ];
        });

        return Inertia::render('admin/tickets/Index', [
            'tickets' => $paginator,
        ]);
    }

    public function create()
    {
        $clients = \App\Models\Client::all()->map(fn($c) => ['id' => $c->id, 'name' => $c->company_name]);
        $users = User::all()->map(fn($u) => ['id' => $u->id, 'name' => $u->name]);

        $clientId = request('client_id');
        $projectId = request('project_id');

        return Inertia::render('admin/tickets/Create', [
            'clients' => $clients,
            'users' => $users,
            'initial_client_id' => $clientId ? (int)$clientId : null,
            'initial_project_id' => $projectId ? (int)$projectId : null,
        ]);
    }

    public function store(TicketRequest $request)
    {
        $ticket = Ticket::create([
            'client_id' => $request->client_id,
            'project_id' => $request->project_id,
            'created_by' => auth()->id(),
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => $request->status,
        ]);

        if ($request->hasFile('attachments')) {
            $ticket->uploadFiles($request->file('attachments'));
        }

        return redirect()->route('admin.tickets.index')->with('flash', [
            'message' => 'Ticket created successfully!',
            'type' => 'success',
        ]);
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['creator', 'assignedTo', 'client', 'project', 'replies.user', 'replies.attachments', 'attachments']);

        $data = [
            'id' => $ticket->id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'creator' => [
                'id' => $ticket->creator->id,
                'name' => $ticket->creator->name,
                'avatar' => null,
                'time_ago' => $ticket->created_at->diffForHumans(),
            ],
            'assigned_to' => $ticket->assignedTo ? [
                'id' => $ticket->assignedTo->id,
                'name' => $ticket->assignedTo->name,
            ] : null,
            'context' => [
                'client_id' => $ticket->client_id,
                'project_id' => $ticket->project_id,
                'name' => $ticket->project?->title ?? $ticket->client?->company_name ?? 'N/A',
                'type' => $ticket->project_id ? 'Project' : 'Client',
            ],
            'replies' => $ticket->replies->map(fn($reply) => [
                'id' => $reply->id,
                'message' => $reply->message,
                'user' => [
                    'id' => $reply->user->id,
                    'name' => $reply->user->name,
                    'avatar' => null,
                ],
                'attachments' => $reply->attachments->map(fn($a) => [
                    'id' => $a->id,
                    'file_name' => $a->name,
                    'url' => \Illuminate\Support\Facades\Storage::url($a->path),
                ]),
                'created_at' => $reply->created_at->format('d M Y, h:i A'),
                'time_ago' => $reply->created_at->diffForHumans(),
            ]),
            'attachments' => $ticket->attachments->map(fn($a) => [
                'id' => $a->id,
                'file_name' => $a->name,
                'url' => $a->path,
            ]),
            'created_at' => $ticket->created_at->format('d M Y, h:i A'),
        ];

        return Inertia::render('admin/tickets/Show', [
            'ticket' => $data,
        ]);
    }

    public function edit(Ticket $ticket)
    {
        $clients = \App\Models\Client::all()->map(fn($c) => ['id' => $c->id, 'name' => $c->company_name]);
        $users = User::all()->map(fn($u) => ['id' => $u->id, 'name' => $u->name]);

        $data = [
            'id' => $ticket->id,
            'title' => $ticket->title,
            'description' => $ticket->description,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'assigned_to' => $ticket->assigned_to,
            'client_id' => $ticket->client_id,
            'project_id' => $ticket->project_id,
            'attachments' => $ticket->attachments->map(fn($a) => [
                'id' => $a->id,
                'file_name' => $a->name,
                'url' => $a->url,
            ]),
        ];

        return Inertia::render('admin/tickets/Create', [
            'ticket' => $data,
            'clients' => $clients,
            'users' => $users,
            'is_edit' => true,
        ]);
    }

    public function update(TicketRequest $request, Ticket $ticket)
    {
        $ticket->update([
            'client_id' => $request->client_id,
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => $request->status,
        ]);

        if ($request->hasFile('attachments')) {
            $ticket->uploadFiles($request->file('attachments'));
        }

        return redirect()->route('admin.tickets.index')->with('flash', [
            'message' => 'Ticket updated successfully!',
            'type' => 'success',
        ]);
    }

    public function changeStatus(Ticket $ticket)
    {
        $status = request()->input('status');
        if (!in_array($status, [Ticket::STATUS_OPEN, Ticket::STATUS_PENDING, Ticket::STATUS_CLOSED])) {
            return redirect()->back()->with('flash', [
                'message' => 'Invalid status',
                'type' => 'danger',
            ]);
        }

        $ticket->update(['status' => $status]);

        return redirect()->back()->with('flash', [
            'message' => 'Status updated!',
            'type' => 'success',
        ]);
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()->route('admin.tickets.index')->with('flash', [
            'message' => 'Ticket deleted successfully!',
            'type' => 'success',
        ]);
    }
}
