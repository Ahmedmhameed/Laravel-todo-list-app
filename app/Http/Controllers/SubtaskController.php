<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Services\Display;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Subtasks on the task details dialog (P2-09, F11, G17, Q19). The task binding is the
 * visibility scope (404 for non-members). Adding needs `addSubtask`: the field-edit rule on the
 * parent plus the three-level limit. The subtask takes the parent's project. Editing, ticking
 * and deleting a subtask use the normal task routes, because a subtask opens the same dialog.
 */
class SubtaskController extends Controller
{
    public function __construct(private readonly TaskService $tasks) {}

    public function index(Task $task): View
    {
        return view('tasks.subtasks', ['task' => $task]);
    }

    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('addSubtask', $task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['nullable', 'date'],
        ]);

        $data = Display::datesFromInput($data, ['due_date']);

        $this->tasks->create($request->user(), [
            'title' => $data['title'],
            'due_date' => $data['due_date'] ?? null,
            'status' => 'backlog',
            'priority' => $task->priority->value,
            'project_id' => $task->project_id,
            'parent_task_id' => $task->id,
        ]);

        return back()
            ->with('open_task', $task->id)
            ->with('open_task_payload', $task->load(['assignees', 'project', 'labels', 'category'])->dialogPayload($request->user()))
            ->with('status', 'Subtask added.');
    }
}
