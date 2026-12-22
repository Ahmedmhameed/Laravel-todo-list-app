<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\LikeSearch;
use App\Services\ProjectService;
use App\Services\TaskService;
use App\Services\TeamService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * @var list<string>
     */
    private const VALID_VIEWS = ['list', 'board', 'table'];

    public function __construct(
        private readonly TaskService $tasks,
        private readonly ProjectService $projects
    ) {}

    /**
     * Render the Task management dashboard.
     *
     * Supports two scopes:
     *  - global: every task the user can access (owned, assigned, or in a
     *    project they belong to), including independent tasks (project_id null)
     *  - project-scoped: filtered to a single project resolved from a
     *    `project_id`, `project_slug`, or `{project}` route parameter
     *
     * The `view` parameter toggles the data layout (list | board | table).
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $project = $this->resolveProjectScope($request);
        $view = $this->resolveView($request);

        // Defensive base query: only tasks the user is allowed to see.
        $query = $this->tasks->queryForUser($user)->withChecklistCounts()->whereNull('parent_task_id');

        // Scope to a single project when one was requested.
        if ($project instanceof Project) {
            $query->where('project_id', $project->id);
        }

        // Eager load relationships once to prevent N+1 in every layout.
        // `project.members` powers the per-task edit/delete permission check.
        $query->with(['project.members', 'project.team', 'assignees', 'labels', 'category']);

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $listLayout = $this->buildListLayout($query);
        $boardLayout = $this->buildBoardLayout($query);
        $tableLayout = $this->buildTableLayout($query, $request);

        return view('dashboard.tasks', [
            'view' => $view,
            'project' => $project,
            'listTasks' => $listLayout,
            'boardTasks' => $boardLayout,
            'tableTasks' => $tableLayout,
            'filters' => $this->currentFilters($request, $project),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
            'projects' => $this->assignableProjects($user),
            ...$this->tagOptions($request->user()),
            'users' => $this->assignableUsers($user),
        ]);
    }

    /**
     * Categories and labels of the teams the user belongs to, for the filter bar and the task
     * dialogs (G15). The dialogs narrow them to the task's team; the server checks it again.
     *
     * @return array{categories: Collection<int, Category>, labels: Collection<int, Label>, tagTeams: Collection<int, Team>}
     */
    private function tagOptions(User $user): array
    {
        $teams = app(TeamService::class)->queryForUser($user)->get(['teams.id', 'teams.name'])->keyBy('id');

        return [
            'categories' => Category::query()->whereIn('team_id', $teams->keys())->orderBy('name')->get(),
            'labels' => Label::query()->whereIn('team_id', $teams->keys())->orderBy('name')->get(),
            'tagTeams' => $teams,
        ];
    }

    /**
     * Projects the current user may attach tasks to (owns or belongs to).
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Project>
     */
    private function assignableProjects(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return Project::query()
            ->where(fn (Builder $q) => $q
                ->where('created_by', $user->id)
                ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $user->id)))
            ->orderBy('name')
            ->get();
    }

    /**
     * Users the current user may assign to tasks (teammates sharing a team).
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function assignableUsers(User $user): \Illuminate\Database\Eloquent\Collection
    {
        return User::query()
            ->whereHas('teams', function (Builder $q) use ($user) {
                $q->where(function (Builder $q) use ($user) {
                    $q->where('owner_id', $user->id)
                        ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $user->id));
                });
            })
            ->orderBy('name')
            ->get();
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.tasks', [
            'view' => 'list',
            'tasks' => $this->tasks->listForUser($user),
            'projects' => $this->assignableProjects($user),
            ...$this->tagOptions($request->user()),
            'users' => $this->assignableUsers($user),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $assigneeIds = $data['assignee_ids'] ?? [];
        $labelIds = $data['label_ids'] ?? [];
        unset($data['assignee_ids'], $data['label_ids']);

        $task = $this->tasks->create($request->user(), $data);
        $this->tasks->syncLabels($task, $labelIds);

        foreach ($assigneeIds as $userId) {
            $this->tasks->assignUser($task, User::findOrFail($userId), $request->user());
        }

        return redirect()->route('tasks.index')
            ->with('status', 'Task created.');
    }

    public function show(Request $request, Task $task): View
    {
        $this->authorize('view', $task);

        $task->load(['category', 'project', 'assignees', 'checklist', 'comments.user', 'subtasks.assignees']);

        return view('dashboard.tasks', [
            'view' => 'list',
            'task' => $task,
            'projects' => $this->assignableProjects($request->user()),
            ...$this->tagOptions($request->user()),
            'users' => $this->assignableUsers($request->user()),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
        ]);
    }

    public function edit(Request $request, Task $task): View
    {
        $this->authorize('updateProgress', $task);

        $user = $request->user();
        $task->load('project');

        return view('dashboard.tasks', [
            'view' => 'list',
            'project' => $task->project,
            'projects' => $this->assignableProjects($user),
            ...$this->tagOptions($request->user()),
            'users' => $this->assignableUsers($user),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->authorize('updateProgress', $task);

        $data = $request->validated();
        $assigneeIds = $data['assignee_ids'] ?? null;
        $labelIds = array_key_exists('label_ids', $data) ? (array) $data['label_ids'] : null;
        unset($data['assignee_ids'], $data['label_ids']);

        // Assignees without edit rights may only change status and progress.
        if ($request->user()->cannot('update', $task)) {
            $data = Arr::only($data, ['status', 'progress_percentage']);
            $assigneeIds = null;
            $labelIds = null;
        }

        $target = null;
        $moving = false;

        if (array_key_exists('project_id', $data)) {
            $targetId = filled($data['project_id']) ? (int) $data['project_id'] : null;
            $moving = $targetId !== $task->project_id;
            $target = $targetId === null ? null : Project::query()->findOrFail($targetId);
            unset($data['project_id']);
        }

        $removedAssignees = DB::transaction(function () use ($request, $task, $data, $assigneeIds, $labelIds, $moving, $target): Collection {
            $this->tasks->update($task, $data);

            if (! is_null($assigneeIds)) {
                $this->tasks->syncAssignees($task, $assigneeIds, $request->user());
            }

            $lost = $moving ? $this->tasks->move($task, $target, $request->user()) : collect();

            if ($labelIds !== null) {
                $this->tasks->syncLabels($task, $labelIds);
            }

            return $lost;
        });

        $response = redirect()->route('tasks.index')->with('status', 'Task updated.');

        return $removedAssignees->isEmpty()
            ? $response
            : $response->with('removed_assignees', $removedAssignees->all());
    }

    /**
     * Data for the "assignees will lose their assignment" warning shown before a move.
     * Nothing is saved. Subtasks move with their parent, so their assignees are included.
     */
    public function movePreview(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $request->validate(['project_id' => ['nullable', 'integer', 'exists:projects,id']]);

        $target = $request->filled('project_id') ? Project::query()->find($request->integer('project_id')) : null;

        if ($target !== null && $request->user()->cannot('createTask', $target)) {
            throw ValidationException::withMessages(['project_id' => 'You cannot add tasks to this project.']);
        }

        if ($task->parent_task_id !== null && $task->parent?->project_id !== $target?->id) {
            throw ValidationException::withMessages(['project_id' => "A subtask stays in its parent's project."]);
        }

        return response()->json([
            'task_id' => $task->id,
            'target_project_id' => $target?->id,
            'affected_task_ids' => $this->tasks->familyOf($task)
                ->reject(fn (Task $member): bool => $member->trashed())
                ->pluck('id')
                ->values()
                ->all(),
            'assignees_losing' => $this->tasks->assignmentsLostOnMove($task, $target, $request->user())->all(),
        ]);
    }

    /**
     * Bring a task back from the trash with the subtasks that were deleted with it (Q20).
     * Refused while its project or team is archived (Q27).
     */
    public function restore(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('restore', $task);

        $this->tasks->restore($task->id);

        return redirect()->route('trash.index')
            ->with('status', 'Task restored.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('delete', $task);

        $this->tasks->delete($task);

        return redirect()->route('tasks.index')
            ->with('status', 'Task deleted.');
    }

    /**
     * Resolve an optional project scope from a request parameter or route key.
     * Only projects the user can access qualify, so an unknown identifier and a
     * forbidden one both answer 404.
     */
    private function resolveProjectScope(Request $request): ?Project
    {
        if (($routeProject = $request->route('project')) instanceof Project) {
            return $routeProject;
        }

        $accessibleProjects = $this->projects->queryForUser($request->user());

        if ($request->filled('project_id')) {
            return $accessibleProjects->findOrFail((int) $request->input('project_id'));
        }

        if ($request->filled('project_slug')) {
            return $accessibleProjects
                ->where('slug', $request->string('project_slug')->toString())
                ->firstOrFail();
        }

        return null;
    }

    /**
     * Normalize the requested view, falling back to the default "list" layout.
     */
    private function resolveView(Request $request): string
    {
        $view = $request->input('view', 'list');

        return in_array($view, self::VALID_VIEWS, true) ? $view : 'list';
    }

    /**
     * Apply search, status, and priority filters using index-friendly columns.
     */
    private function applyFilters(Builder $query, Request $request): void
    {
        if ($search = (string) $request->string('q')->trim()) {
            LikeSearch::apply($query, ['title', 'description'], $search);
        }

        if ($request->filled('status')) {
            $query->whereIn('status', (array) $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->whereIn('priority', (array) $request->input('priority'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('label_id')) {
            $query->whereHas('labels', fn (Builder $labels) => $labels->where('labels.id', $request->integer('label_id')));
        }
    }

    /**
     * Sort by due date. `due_desc` reverses; anything else defaults to
     * ascending with nulls pushed to the end.
     */
    private function applySorting(Builder $query, Request $request): void
    {
        $direction = $request->input('sort') === 'due_desc' ? 'desc' : 'asc';

        // Ensure nulls always appear last regardless of sort direction.
        // Uses a portable SQL expression that works on MySQL, PostgreSQL, SQLite.
        $query->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END, due_date '.$direction);
    }

    /**
     * List view: bucket tasks into timeline groups based on their due date.
     */
    private function buildListLayout(Builder $query): Collection
    {
        $tasks = $query->get();
        $startOfToday = now()->startOfDay();
        $endOfToday = $startOfToday->copy()->endOfDay();
        // A completed task due earlier is not overdue (G27), so it needs its own bucket.
        $isEarlier = fn (Task $task): bool => $task->due_date !== null && $task->due_date->lessThan($startOfToday);

        return collect([
            'overdue' => $tasks
                ->filter(fn (Task $task): bool => $task->isOverdue())
                ->sortBy('due_date'),
            'today' => $tasks
                ->filter(fn (Task $task): bool => $task->due_date !== null && $task->due_date->isSameDay($startOfToday))
                ->sortBy('due_date'),
            'upcoming' => $tasks
                ->filter(fn (Task $task): bool => $task->due_date !== null && $task->due_date->greaterThan($endOfToday))
                ->sortBy('due_date'),
            'completed_earlier' => $tasks
                ->filter(fn (Task $task): bool => $isEarlier($task) && ! $task->isOverdue())
                ->sortByDesc('due_date'),
            'unscheduled' => $tasks
                ->filter(fn (Task $task): bool => $task->due_date === null)
                ->sortBy('created_at'),
        ]);
    }

    /**
     * Board view: group tasks strictly by their status enum value. Every
     * status column is always present (even when empty) for a stable Kanban.
     */
    private function buildBoardLayout(Builder $query): Collection
    {
        $tasks = $query->withCount('comments')->get();

        return collect(TaskStatus::cases())
            ->mapWithKeys(fn (TaskStatus $status): array => [
                $status->value => $tasks
                    ->filter(fn (Task $task): bool => $task->status === $status)
                    ->sortBy('due_date'),
            ]);
    }

    /**
     * Table view: a flat, paginated collection with preserved query string.
     */
    private function buildTableLayout(Builder $query, Request $request): LengthAwarePaginator
    {
        $perPage = (int) $request->input('per_page', 15);

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Snapshot of the active filters so the toolbar can re-render its state.
     *
     * @return array<string, mixed>
     */
    private function currentFilters(Request $request, ?Project $project): array
    {
        return [
            'q' => $request->input('q'),
            'status' => $request->input('status'),
            'priority' => $request->input('priority'),
            'sort' => $request->input('sort'),
            'view' => $request->input('view', 'list'),
            'project_id' => $project?->id,
            'project_slug' => $project?->slug,
        ];
    }
}
