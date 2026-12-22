<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

trait RedirectsToTask
{
    /**
     * The page that lists the task, with its details dialog open. The caller has already
     * checked that the user can see it.
     */
    protected function redirectToTask(Task $task, User $user): RedirectResponse
    {
        $task->loadMissing(['assignees', 'project', 'labels', 'category']);

        $redirect = $task->project_id === null
            ? redirect()->route('dashboard.tasks')
            : redirect()->route('dashboard.project-workspace', $task->project_id);

        return $redirect->with('open_task', $task->id)->with('open_task_payload', $task->dialogPayload($user));
    }
}
