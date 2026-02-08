<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TeamMemberController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$teamMembers = User::with('roles')
			->whereHas('roles', function ($query) {
				$query->where('name', '!=', 'Client');
			})
			->orderBy('id', 'desc')
			->paginate(10);

		return Inertia::render('admin/team-members/Index', [
			'teamMembers' => $teamMembers,
		]);
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return Inertia::render('admin/team-members/Form', [
			'roles' => Role::where('name', '!=', 'Client')->get(),
			'is_edit' => false,
		]);
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|string|email|max:255|unique:users',
			'phone' => 'nullable|string|max:20',
			'job_title' => 'nullable|string|max:100',
			'role' => 'required|exists:roles,name',
		]);

		$user = User::create([
			'name' => $request->name,
			'email' => $request->email,
			'phone' => $request->phone,
			'job_title' => $request->job_title,
			'password' => Hash::make('password'), // Default password
		]);

		$user->assignRole($request->role);

		return redirect()->route('admin.team-members.index')->with('success', 'Team member created successfully.');
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit(User $teamMember)
	{
		return Inertia::render('admin/team-members/Form', [
			'teamMember' => $teamMember->load('roles'),
			'roles' => Role::all(),
			'is_edit' => true,
		]);
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, User $teamMember)
	{
		$request->validate([
			'name' => 'required|string|max:255',
			'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($teamMember->id)],
			'phone' => 'nullable|string|max:20',
			'job_title' => 'nullable|string|max:100',
			'role' => 'required|exists:roles,name',
		]);

		$teamMember->update([
			'name' => $request->name,
			'email' => $request->email,
			'phone' => $request->phone,
			'job_title' => $request->job_title,
		]);

		$teamMember->syncRoles([$request->role]);

		return redirect()->route('admin.team-members.index')->with('success', 'Team member updated successfully.');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy(User $teamMember)
	{
		$teamMember->delete();
		return redirect()->route('admin.team-members.index')->with('success', 'Team member deleted successfully.');
	}
}
