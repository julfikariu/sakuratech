<?php
namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Models\Client;
use App\Models\Project;
use App\Models\Attachment;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\Admin\Project\ProjectRequest;
use App\Http\Requests\Admin\Project\UploadFileRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\FileResource;

class ProjectController extends Controller
{
    public function index()
    {
        $paginator = Project::paginate(10)->withQueryString();

        $projects = $paginator->through(
            fn($invoice) => (new ProjectResource($invoice))->toArray(request())
        );

        return Inertia::render('admin/projects/Index', [
            'projects' => $projects,
        ]);
    }

    public function create()
    {
        $clients = Client::all()->map(function ($client) {
            return [
                'id' => $client->id,
                'company_name' => $client->company_name,
            ];
        });
        return Inertia::render('admin/projects/Form', [
            'clients' => $clients,
            'is_edit' => false,
        ]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create([
            'title'       => $request->title,
            'client_id'   => $request->client_id,
            'type'        => $request->type,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'deadline'    => $request->deadline,
            'status'      => $request->status,
            'progress'    => $request->progress_info,
        ]);

        return redirect()->back()->with('flash', [
            'message' => 'Project created successfully!',
            'type' => 'success'
        ]);
    }

    public function show(Project $project)
    {
        $data = [
            'id'        => $project->id,
            'client_id'   => $project->client_id,
            'title' => $project->title,
            'description'     => $project->description,
            'start_date'   => $project->start_date,
            'deadline'   => $project->deadline,
            'progress'    => $project->progress,
            'status'    => $project->status,
            'created_at' => $project->created_at?->format('d M Y, h:i A'),
        ];
        return Inertia::render('admin/projects/Details', [
            'project' => $data,
        ]);
    }


    public function edit(Project $project)
    {
        $clientId = request('client_id');

        $clientsQuery = Client::query();
        if ($clientId) {
            $clientsQuery->where('id', $clientId);
        }

        $clients = $clientsQuery->get()->map(function ($client) {
            return [
                'id' => $client->id,
                'company_name' => $client->company_name,
            ];
        });

        $data = [
            'id'        => $project->id,
            'title'     => $project->title,
            'client_id' => $project->client_id,
            'description' => $project->description,
            'start_date'=> $project->start_date?->format('Y-m-d'),
            'deadline'  => $project->deadline?->format('Y-m-d'),
            'progress'  => (int) $project->progress,
            'status'    => $project->status,
        ];

        return Inertia::render('admin/projects/Form', [
            'project' => $data,
            'clients' => $clients,
            'is_edit' => true,
        ]);
    }

   public function update(ProjectRequest $request, Project $project)
    {
        $project->update([
            'title'       => $request->title,
            'client_id'   => $request->client_id,
            'type'        => $request->type,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'deadline'    => $request->deadline,
            'status'      => $request->status,
            'progress'    => $request->progress_info ? (int) $request->progress_info : 0,
        ]);

        return redirect()->back()->with('flash', [
            'message' => 'Project updated successfully!',
            'type' => 'success'
        ]);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->back()->with('flash', [
            'message' => 'Project deleted successfully!',
            'type' => 'success'
        ]);
    }

    public function getProjectsByClient(Client $client)
    {
        $projects = Project::where('client_id', $client->id)->get()->map(function ($project) {
            return [
                'id'    => $project->id,
                'title' => $project->title,
            ];
        });

        return response()->json($projects);
    }


    public function files(Project $project)
    {
        $files = $project->attachments;

        return Inertia::render('admin/projects/Files', [
            'project' => $project,
            'files' => FileResource::collection($files)->resolve(),
        ]);
    }

    public function notes(Project $project)
    {
        $notes = $project->notes()->with('user')->orderBy('created_at', 'desc')->get();

        return Inertia::render('admin/projects/Notes', [
            'project' => $project,
            'notes' => \App\Http\Resources\NoteResource::collection($notes),
        ]);
    }

    public function uploadFile(UploadFileRequest $request, Project $project)
    {
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $project->uploadFiles($files);
        }

        return redirect()->route('admin.projects.files', $project->id)->with('flash', [
            'message' => 'Files uploaded successfully!',
            'type' => 'success'
        ]);
    }

    public function deleteFile($attachment): RedirectResponse
    {
        $file = Attachment::find($attachment);

        if ($file) {
            if ($file->path) {
                Storage::disk('public')->delete($file->path);
            }
            $file->delete();

            return redirect()->route('admin.projects.files', $file->attachable_id)->with('flash', [
                'message' => 'File deleted successfully!',
                'type' => 'success'
            ]);
        }

        return redirect()->route('admin.projects.files', $file->attachable_id)->with('flash', [
            'message' => 'File not found!',
            'type' => 'error'
        ]);
    }

    public function tickets(Project $project)
    {
        $tickets = $project->tickets()->with(['assignedTo', 'creator'])->orderBy('created_at', 'desc')->get();

        return Inertia::render('admin/projects/Tickets', [
            'project' => $project,
            'tickets' => $tickets->map(fn($t) => [
                'id' => $t->id,
                'title' => $t->title,
                'status' => $t->status,
                'priority' => $t->priority,
                'assignee_name' => $t->assignedTo?->name ?? 'Unassigned',
                'created_at' => $t->created_at->format('d M Y'),
            ]),
        ]);
    }
}
