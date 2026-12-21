<?php

namespace App\Http\Controllers;

use App\Services\NotificationPresenter;
use App\Services\TaskService;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The notifications page and its actions (P2-11, F28, G20). Everyone reads and clears only
 * their own, so no permission applies; somebody else's id is 404. Opening one marks it read and
 * then checks the visibility scope of what it points to.
 */
class NotificationController extends Controller
{
    public function __construct(
        private readonly TaskService $tasks,
        private readonly TeamService $teams,
    ) {}

    public function index(Request $request): View
    {
        $filter = $request->validate(['filter' => ['nullable', 'in:unread']])['filter'] ?? null;
        $query = $filter === 'unread' ? $request->user()->unreadNotifications() : $request->user()->notifications();

        return view('dashboard.notifications', [
            'notifications' => $query->paginate(20)->withQueryString(),
            'filter' => $filter,
        ]);
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $user = $request->user();
        $notification = $user->notifications()->findOrFail($notification);

        $target = match (NotificationPresenter::kind($notification)) {
            'task' => $this->taskTarget($request, (int) $notification->data['task_id']),
            'team' => $this->teamTarget((int) $notification->data['team_id']),
            default => redirect()->route('dashboard.index'),
        };

        $notification->markAsRead();

        return $target;
    }

    public function read(Request $request, string $notification): RedirectResponse
    {
        $request->user()->notifications()->findOrFail($notification)->markAsRead();

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('status', 'All notifications marked as read.');
    }

    private function taskTarget(Request $request, int $taskId): RedirectResponse
    {
        $user = $request->user();
        $task = $this->tasks->queryForUser($user)->with(['assignees', 'project', 'labels', 'category'])->find($taskId);
        abort_if($task === null, 404);

        $redirect = $task->project_id === null
            ? redirect()->route('dashboard.tasks')
            : redirect()->route('dashboard.project-workspace', $task->project_id);

        return $redirect->with('open_task', $task->id)->with('open_task_payload', $task->dialogPayload($user));
    }

    private function teamTarget(int $teamId): RedirectResponse
    {
        $team = $this->teams->queryForUser(request()->user())->find($teamId);
        abort_if($team === null, 404);

        return redirect()->route('dashboard.team-workspace', $team);
    }
}
