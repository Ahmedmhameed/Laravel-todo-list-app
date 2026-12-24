<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Controllers\Concerns\RedirectsToTask;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * The one route behind the quick status menu and the board drag (P2-08, F09, G16). The list menu
 * posts a form and gets the list back; the board asks for JSON and updates in place. The task
 * binding is the visibility scope (404 for non-members); `updateProgress` is the status-and-
 * progress rule, so viewers get the reason. It changes the status only. `from` is the status
 * the card showed: if someone else changed it meanwhile, nothing is overwritten and the current
 * state comes back with 409. The completed_at rule lives in TaskService::update, and progress
 * follows G14 because it is never touched here.
 */
class TaskStatusController extends Controller
{
    use RedirectsToTask;

    public function __construct(private readonly TaskService $tasks) {}

    public function update(Request $request, Task $task): JsonResponse|RedirectResponse
    {
        $this->authorize('updateProgress', $task);

        $data = $request->validate([
            'status' => ['required', Rule::enum(TaskStatus::class)],
            'from' => ['nullable', Rule::enum(TaskStatus::class)],
        ]);

        $wanted = TaskStatus::from($data['status']);
        $stale = isset($data['from']) && $task->status->value !== $data['from'];
        $changed = ! $stale && $task->status !== $wanted;

        if ($changed) {
            $task = $this->tasks->update($task, ['status' => $wanted->value]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => $task->status->value,
                'stale' => $stale,
                'changed' => $changed,
                'task' => $this->card($request, $task),
            ], $stale ? 409 : 200);
        }

        // The list menu posts its form: back to the list like the other task saves. A board form
        // without the script says where it came from.
        return $this->redirectToWorkspaceOr('tasks.index', $request, $this->originParameters($request))->with(
            $stale ? 'error' : 'status',
            $stale
                ? 'This task was already moved to '.$task->status->label().' by someone else. Nothing was changed.'
                : ($changed ? 'Task moved to '.$wanted->label().'.' : 'Task is already '.$wanted->label().'.')
        );
    }

    /**
     * The updated card for the page: the same payload the row and the dialogs read.
     *
     * @return array<string, mixed>
     */
    private function card(Request $request, Task $task): array
    {
        $task->load(['assignees', 'project', 'labels', 'category']);

        return $task->dialogPayload($request->user()) + [
            'completed_at' => $task->completed_at?->toIso8601String(),
            // Whether the date is shown in red, so a moved card can be recoloured (G26, G27).
            'overdue' => $task->isOverdue(),
        ];
    }
}
