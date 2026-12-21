<?php

namespace App\Http\Controllers;

use App\Models\Checklist;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Checklist items on the task details dialog (P2-06, F15, G14). The task route binding is the
 * visibility scope, so a user who cannot see the task gets 404 on every route here. Ticking
 * needs `updateProgress` (status and progress rights); adding, editing, deleting and
 * reordering need `update` (field-edit rights). Items are not subtasks.
 */
class ChecklistController extends Controller
{
    public function index(Task $task): View
    {
        return view('tasks.checklist', ['task' => $task]);
    }

    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $data = $request->validate(['title' => ['required', 'string', 'max:255']]);

        $task->checklist()->create([
            'title' => $data['title'],
            'completed' => false,
            'order' => ((int) $task->checklist()->max('order')) + 1,
        ]);

        return $this->back($task, 'Checklist item added.');
    }

    public function update(Request $request, Task $task, Checklist $item): RedirectResponse
    {
        abort_unless($item->task_id === $task->id, 404);
        $this->authorize('update', $task);

        $data = $request->validate(['title' => ['required', 'string', 'max:255']]);
        $item->update(['title' => $data['title']]);

        return $this->back($task, 'Checklist item updated.');
    }

    public function toggle(Request $request, Task $task, Checklist $item): RedirectResponse
    {
        abort_unless($item->task_id === $task->id, 404);
        $this->authorize('updateProgress', $task);

        $data = $request->validate(['completed' => ['required', 'boolean']]);
        $item->update(['completed' => (bool) $data['completed']]);

        return $this->back($task, 'Checklist updated.');
    }

    public function move(Request $request, Task $task, Checklist $item): RedirectResponse
    {
        abort_unless($item->task_id === $task->id, 404);
        $this->authorize('update', $task);

        $data = $request->validate(['direction' => ['required', 'in:up,down']]);

        $ids = $task->checklist()->pluck('id')->all();
        $index = array_search($item->id, $ids, true);
        $swap = $data['direction'] === 'up' ? $index - 1 : $index + 1;

        if (isset($ids[$swap])) {
            [$ids[$index], $ids[$swap]] = [$ids[$swap], $ids[$index]];
        }

        $this->renumber($ids);

        return $this->back($task, 'Checklist reordered.');
    }

    public function destroy(Task $task, Checklist $item): RedirectResponse
    {
        abort_unless($item->task_id === $task->id, 404);
        $this->authorize('update', $task);

        $item->delete();
        $this->renumber($task->checklist()->pluck('id')->all());

        return $this->back($task, 'Checklist item deleted.');
    }

    /**
     * Gives the items 1..n in the given order, so the order stays stable after a delete or
     * for rows that share an order value.
     *
     * @param  array<int, int>  $ids
     */
    private function renumber(array $ids): void
    {
        foreach (array_values($ids) as $position => $id) {
            Checklist::query()->whereKey($id)->update(['order' => $position + 1]);
        }
    }

    private function back(Task $task, string $status): RedirectResponse
    {
        return back()->with('open_task', $task->id)->with('status', $status);
    }
}
