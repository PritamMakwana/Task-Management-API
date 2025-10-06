<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'created',
            'module' => 'task',
            'description' => "Task '{$task->title}' created by {$user?->name}"
        ]);
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'updated',
            'module' => 'task',
            'description' => "Task '{$task->title}' updated by {$user?->name}"
        ]);
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'deleted',
            'module' => 'task',
            'description' => "Task '{$task->title}' deleted by {$user?->name}"
        ]);
    }
}
