<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Inertia\Inertia;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\In;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\ProjectResource;
use App\Http\Requests\Admin\Client\ClientRequest;

use App\Services\ClientService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
	protected $clientService;

	public function __construct(ClientService $clientService)
	{
		$this->clientService = $clientService;
	}

	public function index()
	{
		$paginator = Client::filtered(request()->only('q'))
			->orderBy('created_at', 'desc')
			->paginate(25)->withQueryString();

		$paginator->getCollection()->transform(function ($client) {
			return [
				'id'           => $client->id,
				'user_id'      => $client->user_id,
				'company_name' => $client->company_name,
				'phone'        => $client->phone,
				'project'      => $client->projects()->count(),
				'invoice'      => $client->invoices()->sum('amount'),
				'payment'      => $client->payments()->sum('amount'),
				'status'       => $client->status,
				'created_at'   => $client->created_at?->format('d M Y, h:i A'),
			];
		});

		return Inertia::render('admin/clients/Index', [
			'clients' => $paginator,
		]);
	}

	public function create()
	{
		return Inertia::render('admin/clients/Form');
	}

	public function store(ClientRequest $request)
	{
		try {
			$this->clientService->createClient($request->validated());

			return redirect()->route('admin.clients.index')->with('flash', [
				'message' => 'Client created successfully!',
				'type' => 'success'
			]);
		} catch (Exception $e) {
			Log::error('Client creation failed', [
				'error' => $e->getMessage()
			]);

			return back()->withInput()->with('flash', [
				'message' => 'Failed to create client.',
				'type' => 'error'
			]);
		}
	}

	public function show(Client $client)
	{
		// Load related data
		$client->load('user');

		$data = [
			'id'        => $client->id,
			'user_id'   => $client->user_id,
			'company_name' => $client->company_name,
			'phone'     => $client->phone,
			'address'   => $client->address,
			'website'   => $client->website,
			'status'    => $client->status,
			'created_at' => $client->created_at?->format('d M Y, h:i A'),
		];

		return Inertia::render('admin/clients/Details', [
			'client' => $data,
		]);
	}


	public function edit(Client $client)
	{
		$data = [
			'id'        => $client->id,
			'name'      => $client->user->name,
			'email'     => $client->user->email,
			'company_name' => $client->company_name,
			'phone'     => $client->phone,
			'address'   => $client->address,
			'website'   => $client->website,
			'status'    => $client->status,
		];

		return Inertia::render('admin/clients/Edit', [
			'client' => $data,
			'is_edit' => true,
		]);
	}

	public function update(ClientRequest $request, Client $client)
	{
		try {
			$this->clientService->updateClient($client, $request->validated());

			return redirect()->route('admin.clients.index')->with('flash', [
				'message' => 'Client updated successfully!',
				'type' => 'success'
			]);
		} catch (Exception $e) {
			Log::error('Client update failed', [
				'client_id' => $client->id,
				'error' => $e->getMessage()
			]);

			return back()->withInput()->with('flash', [
				'message' => 'Failed to update client. Please try again.',
				'type' => 'error'
			]);
		}
	}

	public function destroy(Client $client): RedirectResponse
	{

		$client->user->delete();
		$client->delete();

		return redirect()->route('admin.clients.index')->with('flash', [
			'message' => 'Client deleted successfully!',
			'type' => 'success'
		]);
	}


	public function projects(Client $client)
	{
		$paginator = $client->projects()->paginate(10);
		$projects = $paginator->through(
			fn($invoice) => (new ProjectResource($invoice))->toArray(request())
		);

		return Inertia::render('admin/clients/Projects', [
			'client' => $client,
			'projects' => $projects,
		]);
	}

	public function invoices(Client $client)
	{
		$paginator = $client->invoices()->paginate(10);

		$invoices = $paginator->through(
			fn($invoice) => (new InvoiceResource($invoice))->toArray(request())
		);

		return Inertia::render('admin/clients/Invoices', [
			'client' => $client,
			'invoices' => $invoices,
		]);
	}

	public function payments(Client $client)
	{
		$payments = $client->payments()->get();

		return Inertia::render('admin/clients/Payments', [
			'client' => $client,
			'payments' => $payments,
		]);
	}

	public function notes(Client $client)
	{
		$notes = $client->notes()->with('user')->orderBy('created_at', 'desc')->get();

		return Inertia::render('admin/clients/Notes', [
			'client' => $client,
			'notes' => \App\Http\Resources\NoteResource::collection($notes),
		]);
	}

	public function changePasswordForm(Client $client)
	{
		$data = [
			'id'        => $client->id,
			'company_name' => $client->company_name,
			'email'     => $client->user->email,
		];
		return Inertia::render('admin/clients/ChangePassword', [
			'client' => $data,
		]);
	}

	public function changePassword(Request $request, Client $client): RedirectResponse
	{
		$request->validate([
			'password' => ['required', 'string', 'min:8', 'confirmed'],
		]);


		$client->user->update([
			'password' => bcrypt($request->password),
		]);

		return redirect()->route('admin.clients.show', $client->id)->with('flash', [
			'message' => 'Password changed successfully!',
			'type' => 'success'
		]);
	}

	public function files(Client $client)
	{
		$files = $client->attachments;

		return Inertia::render('admin/clients/Files', [
			'client' => $client,
			'files' => \App\Http\Resources\FileResource::collection($files)->resolve(),
		]);
	}

	public function uploadFile(\App\Http\Requests\Admin\Project\UploadFileRequest $request, Client $client)
	{
		if ($request->hasFile('files')) {
			$files = $request->file('files');
			$client->uploadFiles($files);
		}

		return redirect()->route('admin.clients.files', $client->id)->with('flash', [
			'message' => 'Files uploaded successfully!',
			'type' => 'success'
		]);
	}

	public function deleteFile($attachment): RedirectResponse
	{
		$file = \App\Models\Attachment::find($attachment);

		if ($file) {
			if ($file->path) {
				\Illuminate\Support\Facades\Storage::disk('public')->delete($file->path);
			}
			$file->delete();

			return redirect()->route('admin.clients.files', $file->attachable_id)->with('flash', [
				'message' => 'File deleted successfully!',
				'type' => 'success'
			]);
		}

		return redirect()->back()->with('flash', [
			'message' => 'File not found!',
			'type' => 'error'
		]);
	}

	public function tickets(Client $client)
	{
		$tickets = $client->tickets()->with(['assignedTo', 'creator'])->orderBy('created_at', 'desc')->get();

		return Inertia::render('admin/clients/Tickets', [
			'client' => $client,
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
