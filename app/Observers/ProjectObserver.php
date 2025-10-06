<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'created',
            'module' => 'project',
            'description' => "Project '{$project->name}' created by {$user?->name}"
        ]);
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'updated',
            'module' => 'project',
            'description' => "Project '{$project->name}' updated by {$user?->name}"
        ]);
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => 'deleted',
            'module' => 'project',
            'description' => "Project '{$project->name}' deleted by {$user?->name}"
        ]);
    }
}
