<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Comments on the task details dialog (P2-05, Q10, G13). The task route binding is the
 * visibility scope, so a user who cannot see the task gets 404 on every route here. The
 * policies decide the rest: TaskPolicy::comment for posting and replying, TaskCommentPolicy
 * for edit and delete. Replies are one level deep.
 */
class TaskCommentController extends Controller
{
    public function index(Task $task): View
    {
        return view('tasks.comments', ['task' => $task]);
    }

    public function store(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('comment', $task);

        $data = $request->validate([
            'comment' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        if (($data['parent_id'] ?? null) !== null) {
            $parent = TaskComment::query()->where('task_id', $task->id)->find($data['parent_id']);

            if ($parent === null) {
                throw ValidationException::withMessages(['parent_id' => 'That comment is not on this task.']);
            }

            if ($parent->parent_id !== null) {
                throw ValidationException::withMessages(['parent_id' => 'Replies go under a comment, not under another reply.']);
            }
        }

        $task->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $data['parent_id'] ?? null,
            'comment' => $data['comment'],
        ]);

        return back()->with('open_task', $task->id)->with('status', 'Comment posted.');
    }

    public function update(Request $request, Task $task, TaskComment $comment): RedirectResponse
    {
        abort_unless($comment->task_id === $task->id, 404);
        $this->authorize('update', $comment);

        $data = $request->validate(['comment' => ['required', 'string', 'max:5000']]);

        $comment->update(['comment' => $data['comment'], 'edited_at' => now()]);

        return back()->with('open_task', $task->id)->with('status', 'Comment updated.');
    }

    public function destroy(Task $task, TaskComment $comment): RedirectResponse
    {
        abort_unless($comment->task_id === $task->id, 404);
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('open_task', $task->id)->with('status', 'Comment deleted.');
    }
}
