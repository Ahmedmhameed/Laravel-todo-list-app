<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RedirectsToTask;
use App\Services\NotificationAccess;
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
    use RedirectsToTask;

    public function __construct(
        private readonly TaskService $tasks,
        private readonly TeamService $teams,
        private readonly NotificationAccess $access,
    ) {}

    public function index(Request $request): View
    {
        $filter = $request->validate(['filter' => ['nullable', 'in:unread']])['filter'] ?? null;
        $query = $this->access->queryForUser($request->user());

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        return view('dashboard.notifications', [
            'notifications' => $query->paginate(20)->withQueryString(),
            'filter' => $filter,
        ]);
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $user = $request->user();
        $notification = $user->notifications()->findOrFail($notification);

        // G52: one that names something the user has lost leads back to the list, not to a 404.
        if (! $this->access->queryForUser($user)->whereKey($notification->id)->exists()) {
            return redirect()->route('dashboard.notifications')->with('status', 'That notification is no longer available.');
        }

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
        $this->access->queryForUser($request->user())->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('status', 'All notifications marked as read.');
    }

    private function taskTarget(Request $request, int $taskId): RedirectResponse
    {
        $user = $request->user();
        $task = $this->tasks->queryForUser($user)->with(['assignees', 'project', 'labels', 'category'])->findOrFail($taskId);

        return $this->redirectToTask($task, $user);
    }

    private function teamTarget(int $teamId): RedirectResponse
    {
        $team = $this->teams->queryForUser(request()->user())->findOrFail($teamId);

        return redirect()->route('dashboard.team-workspace', $team);
    }
}
