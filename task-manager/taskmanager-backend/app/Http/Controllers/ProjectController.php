<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::paginate(12);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $projectData = $request -> validated();
        //$projectData['user_id'] = $request->user()->id;
        $projectData['user_id'] = 3;

        $project = Project::create($projectData);
        return response()->json(['project' => $project], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        return response() -> json(['project' => $project]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        //if($project -> user_id !== FacadesAuth::user()->id)
        //{
        //    abort(403);
        //}

        $project->update($request->validated());
        return response() -> json(['project' => $project], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        
        $project -> delete();
        return response()->json(null, 204);
    }
}
