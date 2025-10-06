<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Requests\ProjectStoreRequest;
use App\Http\Requests\ProjectUpdateRequest;

class ProjectController extends Controller
{
    /**
     * Display a listing of all projects.
     *
     * @method GET /api/projects
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $projects = Project::with('creator')->get();
        return response()->json(['status' => true, 'message' => 'Projects fetched', 'data' => $projects]);
    }

    /**
     * Store a newly created project (Admin only).
     *
     * @method POST /api/projects
     * @param ProjectStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(ProjectStoreRequest $request)
    {
        $user = $request->user();
        $project = Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => $user->id
        ]);

        return response()->json(['status' => true, 'message' => 'Project created successfully', 'data' => $project], 201);
    }

    /**
     * Display a specific project and its tasks.
     *
     * @method GET /api/projects/{id}
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $project = Project::with('tasks')->find($id);
        if (!$project) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }
        return response()->json(['status' => true, 'message' => 'Project fetched', 'data' => $project]);
    }

    /**
     * Update a specific project (Admin only).
     *
     * @method PUT /api/projects/{id}
     * @param ProjectUpdateRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(ProjectUpdateRequest $request, $id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }

        $project->update($request->only(['name', 'description']));

        return response()->json(['status' => true, 'message' => 'Project updated', 'data' => $project]);
    }

    /**
     * Remove a specific project (Admin only).
     *
     * @method DELETE /api/projects/{id}
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $project = Project::find($id);
        if (!$project) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }

        $project->delete();

        return response()->json(['status' => true, 'message' => 'Project deleted']);
    }

    /**
     * Display tasks under a specific project.
     *
     * @method GET /api/projects/{project_id}/tasks
     * @param int $project_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function tasks($project_id)
    {
        $project = Project::with('tasks.assignedUser')->find($project_id);
        if (!$project) {
            return response()->json(['status' => false, 'message' => 'Project not found'], 404);
        }
        return response()->json(['status' => true, 'message' => 'Tasks fetched', 'data' => $project->tasks]);
    }
}
