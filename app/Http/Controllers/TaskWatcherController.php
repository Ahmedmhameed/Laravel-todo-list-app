<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Watching on the task details dialog (P2-12, F17, G21). The task binding is the visibility
 * scope, so a user who cannot see the task gets 404 on every route here. TaskPolicy::watch
 * refuses both actions in an archived project or team. Each user only changes their own watch.
 */
class TaskWatcherController extends Controller
{
    public function index(Task $task): View
    {
        return view('tasks.watchers', ['task' => $task]);
    }

    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('watch', $task);

        $task->addWatcher($request->user());

        return $this->backToTask($request, $task, 'You are watching this task.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('watch', $task);

        $task->watchers()->detach($request->user()->id);

        return $this->backToTask($request, $task, 'You stopped watching this task.');
    }

    /**
     * Reopens the dialog. The payload covers a task that has no row on the page, such as a subtask.
     */
    private function backToTask(Request $request, Task $task, string $status): RedirectResponse
    {
        return back()
            ->with('open_task', $task->id)
            ->with('open_task_payload', $task->load(['assignees', 'project', 'labels', 'category'])->dialogPayload($request->user()))
            ->with('status', $status);
    }
}
