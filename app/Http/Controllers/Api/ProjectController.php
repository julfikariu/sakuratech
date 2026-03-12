<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Resources\ProjectResource;

class ProjectController extends Controller
{
	public function index()
	{
		$projects = Project::all();

		return  ProjectResource::collection($projects);
	}

	public function show($id)
	{
		$project = Project::find($id);

		return new ProjectResource($project);
	}

	public function files($id)
	{
		$project = Project::with('files')->find($id);

		return new ProjectResource($project);
	}
}
