<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;

class TaskController extends Controller
{
    /**
     * Store a newly created task (Admin only).
     *
     * @method POST /api/tasks
     * @param TaskStoreRequest $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function store(TaskStoreRequest $request)
    {
        $user = $request->user();

        $task = Task::create($request->only([
            'project_id',
            'title',
            'description',
            'status',
            'assigned_user_id',
            'deadline'
        ]));

        return response()->json(['status' => true, 'message' => 'Task created successfully', 'data' => $task], 201);
    }

    /**
     * Update a specific task.
     *
     * @method PUT /api/tasks/{id}
     * @param TaskUpdateRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(TaskUpdateRequest $request, $id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['status' => false, 'message' => 'Task not found'], 404);

        $user = $request->user();

        // Member can only update tasks assigned to them
        if (!$user->isAdmin() && $task->assigned_user_id !== $user->id) {
            return response()->json(['status' => false, 'message' => 'Forbidden. Members can only update their assigned tasks.'], 403);
        }

        $task->update($request->only(['title', 'description', 'status', 'assigned_user_id', 'deadline']));

        return response()->json(['status' => true, 'message' => 'Task updated successfully', 'data' => $task]);
    }

    /**
     * Remove a specific task (Admin only).
     *
     * @method DELETE /api/tasks/{id}
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Request $request, $id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['status' => false, 'message' => 'Task not found'], 404);

        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json(['status' => false, 'message' => 'Forbidden. Admins only.'], 403);
        }

        $task->delete();

        return response()->json(['status' => true, 'message' => 'Task deleted successfully']);
    }
}
