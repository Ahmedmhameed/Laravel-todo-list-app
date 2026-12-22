<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Label;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TaskService
{
    /**
     * Base query for every task the user is allowed to see: owned, assigned,
     * or belonging to a project the user can access (project member, or the
     * default access every member of the project's team has).
     */
    public function queryForUser(User $user): Builder
    {
        return Task::query()
            ->where(function (Builder $query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhereHas('assignees', fn (Builder $q) => $q->where('users.id', $user->id))
                    ->orWhereHas('project.members', fn (Builder $q) => $q->where('users.id', $user->id))
                    ->orWhereHas('project.team.members', fn (Builder $q) => $q->where('users.id', $user->id))
                    ->orWhereHas('project.team', fn (Builder $q) => $q->where('owner_id', $user->id));
            });
    }

    /**
     * Users the actor may assign to a task. For a project task that is everyone
     * with access to the project (project members, the team and its owner, the
     * creator). For an independent task it is the actor and their teammates.
     *
     * @return Builder<User>
     */
    public function assignableUsers(User $actor, ?Project $project = null): Builder
    {
        if ($project instanceof Project) {
            return User::query()->where(fn (Builder $query) => $query
                ->whereHas('projects', fn (Builder $q) => $q->where('projects.id', $project->id))
                ->orWhereHas('teams', fn (Builder $q) => $q->where('teams.id', $project->team_id))
                ->orWhereHas('ownedTeams', fn (Builder $q) => $q->where('teams.id', $project->team_id))
                ->orWhere('users.id', $project->created_by));
        }

        return User::query()->where(fn (Builder $query) => $query
            ->where('users.id', $actor->id)
            ->orWhereHas('teams', fn (Builder $q) => $q->where(fn (Builder $q) => $q
                ->where('owner_id', $actor->id)
                ->orWhereHas('members', fn (Builder $q) => $q->where('users.id', $actor->id)))));
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function listForUser(User $user, array $filters = []): LengthAwarePaginator
    {
        $query = $this->queryForUser($user);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['project_id'])) {
            $query->where('project_id', $filters['project_id']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['assignee_id'])) {
            $query->whereHas('assignees', fn (Builder $q) => $q->where('users.id', $filters['assignee_id']));
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(fn (Builder $q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        return $query
            ->with(['category', 'project', 'assignees'])
            ->orderByDesc('created_at')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findForUser(User $user, int $id): Task
    {
        return $this->queryForUser($user)
            ->with([
                'category',
                'project',
                'assignees',
                'checklist',
                'comments.user',
                'subtasks.assignees',
            ])
            ->findOrFail($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(User $user, array $data): Task
    {
        $data['user_id'] = $user->id;
        $data['progress_percentage'] ??= 0;

        if (($data['status'] ?? null) === 'completed') {
            $data['completed_at'] = now();
        }

        $task = Task::create($data);
        $task->addWatcher($user);
        app(ActivityRecorder::class)->task('task.created', $task, [], $user);

        return $task;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Task $task, array $data): Task
    {
        // G14, G17: while subtasks or a checklist exist the manual field is ignored and keeps its value.
        if (array_key_exists('progress_percentage', $data) && ($data['progress_percentage'] === null || $task->checklist()->exists() || $task->subtasks()->exists())) {
            unset($data['progress_percentage']);
        }

        if (array_key_exists('status', $data) && $data['status'] === 'completed') {
            $data['completed_at'] = $task->completed_at ?? now();
        }

        if (array_key_exists('status', $data) && $data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        $statusBefore = $task->status->value;
        $task->update($data);
        $this->recordEdit($task, $statusBefore);

        return $task->fresh();
    }

    /**
     * G19: a status change and a field edit are two actions, each recorded once, and nothing is
     * recorded when nothing changed. Completion time and progress follow the status and are not
     * separate edits.
     */
    private function recordEdit(Task $task, string $statusBefore): void
    {
        $changes = $task->getChanges();
        $recorder = app(ActivityRecorder::class);

        $fields = collect(array_keys($changes))
            ->reject(fn (string $field): bool => in_array($field, ['status', 'completed_at', 'updated_at'], true))
            ->map(fn (string $field): string => str_replace(['_id', '_percentage', '_at'], '', $field))
            ->values()
            ->all();

        if ($fields !== []) {
            $recorder->task('task.updated', $task, ['fields' => $fields]);
        }

        if (array_key_exists('status', $changes)) {
            $recorder->task('task.status_changed', $task, ['from' => $statusBefore, 'to' => $task->status->value]);
            app(NotificationDispatcher::class)->taskStatusChanged($task, $statusBefore, $task->status->value);
        }
    }

    public function delete(Task $task): void
    {
        $task->delete();
        app(ActivityRecorder::class)->task('task.deleted', $task);
    }

    /**
     * Trashed tasks the user can see, newest deletion first. Subtasks that were deleted with
     * a parent that is still in the trash are left out: they come back with the parent.
     *
     * @return Builder<Task>
     */
    public function trashedForUser(User $user): Builder
    {
        return $this->queryForUser($user)
            ->onlyTrashed()
            ->where(fn (Builder $query) => $query
                ->whereNull('deleted_with_task_id')
                ->orWhereNotIn('deleted_with_task_id', Task::onlyTrashed()->select('id')))
            ->orderByDesc('deleted_at')
            ->orderByDesc('id');
    }

    /**
     * How many subtasks (nested ones too) come back when each of these trashed tasks is
     * restored: the ones deleted by the cascade from that task, not the ones deleted earlier.
     *
     * @param  Collection<int, Task>  $tasks
     * @return array<int, int>
     */
    public function cascadedSubtaskCounts(Collection $tasks): array
    {
        $counts = [];

        foreach ($tasks as $task) {
            $frontier = [$task->id];
            $total = 0;

            while ($frontier !== []) {
                $ids = Task::onlyTrashed()->whereIn('deleted_with_task_id', $frontier)->pluck('id')->all();
                $total += count($ids);
                $frontier = $ids;
            }

            $counts[$task->id] = $total;
        }

        return $counts;
    }

    public function restore(int $id): Task
    {
        $task = Task::withTrashed()->findOrFail($id);

        if ($task->trashed()) {
            $task->restore();
            app(ActivityRecorder::class)->task('task.restored', $task);
        }

        return $task;
    }

    /**
     * The task and all its descendants, soft-deleted ones included, task first.
     *
     * @return Collection<int, Task>
     */
    public function familyOf(Task $task): Collection
    {
        $family = collect([$task]);
        $seen = [$task->id => true];
        $frontier = [$task->id];

        while ($frontier !== []) {
            $children = Task::withTrashed()
                ->whereIn('parent_task_id', $frontier)
                ->get()
                ->reject(fn (Task $child): bool => isset($seen[$child->id]));

            $frontier = [];

            foreach ($children as $child) {
                $seen[$child->id] = true;
                $frontier[] = $child->id;
                $family->push($child);
            }
        }

        return $family;
    }

    /**
     * Every task a hard delete of these projects removes: the tasks of the projects, trashed
     * ones included, plus all their descendants even if a legacy subtask sits outside.
     *
     * @param  array<int, int>  $projectIds
     * @return Collection<int, object{id: int, parent_task_id: int|null, deleted_at: string|null}>
     */
    public function tasksRemovedWithProjects(array $projectIds): Collection
    {
        return $this->withDescendants(
            DB::table('tasks')->whereIn('project_id', $projectIds)->get(['id', 'title', 'parent_task_id', 'deleted_at'])
        );
    }

    /**
     * Every task an account deletion removes (Q23): the user's independent tasks, trashed
     * ones included, plus all their descendants, whoever created them.
     *
     * @return Collection<int, object{id: int, title: string, parent_task_id: int|null, deleted_at: string|null}>
     */
    public function independentTasksOf(User $user): Collection
    {
        return $this->withDescendants(
            DB::table('tasks')->where('user_id', $user->id)->whereNull('project_id')->get(['id', 'title', 'parent_task_id', 'deleted_at'])
        );
    }

    /**
     * @return DeletionImpact the counts of independentTasksOf()
     */
    public function deletionImpactForIndependentTasksOf(User $user): DeletionImpact
    {
        return $this->impactOf($this->independentTasksOf($user));
    }

    /**
     * Permanently delete the user's independent tasks with their subtasks (trashed ones too).
     */
    public function purgeIndependentTasksOf(User $user): void
    {
        $this->purge($this->independentTasksOf($user));
    }

    /**
     * Add every descendant (trashed ones too) of the given task rows.
     *
     * @param  Collection<int, object{id: int, title: string, parent_task_id: int|null, deleted_at: string|null}>  $roots
     * @return Collection<int, object{id: int, title: string, parent_task_id: int|null, deleted_at: string|null}>
     */
    private function withDescendants(Collection $roots): Collection
    {
        $rows = $roots->keyBy('id');
        $frontier = $rows->keys()->all();

        while ($frontier !== []) {
            $children = collect($frontier)->chunk(500)->flatMap(
                fn (Collection $ids) => DB::table('tasks')->whereIn('parent_task_id', $ids->all())->get(['id', 'title', 'parent_task_id', 'deleted_at'])
            )->reject(fn (object $row): bool => $rows->has($row->id));

            $frontier = $children->pluck('id')->all();

            foreach ($children as $child) {
                $rows->put($child->id, $child);
            }
        }

        return $rows->values();
    }

    /**
     * @param  Collection<int, object{id: int, parent_task_id: int|null, deleted_at: string|null}>  $rows
     */
    private function impactOf(Collection $rows): DeletionImpact
    {
        return new DeletionImpact(
            tasks: $rows->whereNull('parent_task_id')->count(),
            subtasks: $rows->whereNotNull('parent_task_id')->count(),
            trashed: $rows->whereNotNull('deleted_at')->count(),
        );
    }

    /**
     * @param  Collection<int, object{id: int}>  $rows
     */
    private function purge(Collection $rows): void
    {
        $rows->pluck('id')
            ->chunk(500)
            ->each(fn (Collection $ids) => DB::table('tasks')->whereIn('id', $ids->all())->delete());
    }

    /**
     * @param  array<int, int>  $projectIds
     */
    public function deletionImpactForProjects(array $projectIds): DeletionImpact
    {
        return $this->impactOf($this->tasksRemovedWithProjects($projectIds));
    }

    /**
     * Permanently delete those tasks (trashed ones too) before their projects go. Assignments,
     * comments, checklists and the like follow through their own cascading keys.
     *
     * @param  array<int, int>  $projectIds
     */
    public function purgeTasksOfProjects(array $projectIds): void
    {
        $this->purge($this->tasksRemovedWithProjects($projectIds));
    }

    /**
     * Who would lose their assignment if the task, with its subtasks, moved to the
     * target project (null means an independent task). An assignee keeps their
     * assignment only if they can be assigned in the target: project members, team
     * members of the target's team, or, for an independent target, the actor and their
     * teammates. Live tasks only. This is the Q21 warning shown before saving.
     *
     * @return Collection<int, array{user_id: int, name: string, task_ids: list<int>}>
     */
    public function assignmentsLostOnMove(Task $task, ?Project $target, User $actor): Collection
    {
        $taskIds = $this->familyOf($task)
            ->reject(fn (Task $member): bool => $member->trashed())
            ->pluck('id');

        return $this->assignmentsOutsideTarget($taskIds, $target, $actor)
            ->groupBy('user_id')
            ->map(fn (Collection $rows, int|string $userId): array => [
                'user_id' => (int) $userId,
                'name' => $rows->first()->user->name,
                'task_ids' => $rows->pluck('task_id')->map(fn ($id): int => (int) $id)->sort()->values()->all(),
            ])
            ->values();
    }

    /**
     * Move a task and all its subtasks (soft-deleted ones too) to the target project
     * and cancel the assignments that lose access there. A subtask cannot move away
     * from its parent on its own. Returns the cancelled assignments of live tasks.
     *
     * @return Collection<int, array{user_id: int, name: string, task_ids: list<int>}>
     *
     * @throws DomainException
     */
    public function move(Task $task, ?Project $target, User $actor): Collection
    {
        if ($task->parent_task_id !== null) {
            $parent = Task::withTrashed()->find($task->parent_task_id);

            if ($parent === null || $parent->project_id !== $target?->id) {
                throw new DomainException("A subtask stays in its parent's project.");
            }
        }

        return DB::transaction(function () use ($task, $target, $actor): Collection {
            $lost = $this->assignmentsLostOnMove($task, $target, $actor);
            $familyIds = $this->familyOf($task)->pluck('id');

            TaskAssignment::query()
                ->whereIn('task_id', $familyIds)
                ->whereNotIn('user_id', $this->assignableUsers($actor, $target)->select('users.id'))
                ->delete();

            Task::withTrashed()->whereIn('id', $familyIds)->update(['project_id' => $target?->id]);

            // G15: categories and labels belong to a team, so the ones of another team go.
            $teamCategories = Category::query()->where('team_id', $target?->team_id)->select('id');
            Task::withTrashed()->whereIn('id', $familyIds)->whereNotIn('category_id', $teamCategories)->update(['category_id' => null]);
            DB::table('task_labels')->whereIn('task_id', $familyIds)
                ->whereNotIn('label_id', Label::query()->where('team_id', $target?->team_id)->select('id'))->delete();

            $task->setAttribute('project_id', $target?->id)->syncOriginalAttribute('project_id');
            app(ActivityRecorder::class)->task('task.updated', $task, ['fields' => ['project']], $actor);

            return $lost;
        });
    }

    /**
     * Make the task's labels exactly the given ones. They were checked against the task's team
     * by the request, so nothing here widens the scope (G15).
     *
     * @param  array<int, int|string|null>  $labelIds
     */
    public function syncLabels(Task $task, array $labelIds): void
    {
        $task->labels()->sync(collect($labelIds)->filter(fn ($id) => filled($id))->map(fn ($id): int => (int) $id)->unique()->all());
    }

    /**
     * Make the task's assignees exactly the given users. New assignees are recorded as
     * assigned by `$assignedBy`, existing ones keep their original assignment details.
     *
     * @param  array<int, int|string>  $userIds
     */
    public function syncAssignees(Task $task, array $userIds, User $assignedBy): void
    {
        $wanted = collect($userIds)->map(fn ($id): int => (int) $id)->unique();
        $current = $task->assignees()->pluck('users.id')->map(fn ($id): int => (int) $id);

        $removed = $current->diff($wanted)->all();
        $names = User::query()->whereIn('id', $removed)->pluck('name', 'id');
        $task->assignees()->detach($removed);

        foreach ($removed as $userId) {
            app(ActivityRecorder::class)->task('task.unassigned', $task, ['assignee' => $names[$userId] ?? ''], $assignedBy);
        }

        User::query()->whereIn('id', $wanted->diff($current)->all())->get()
            ->each(fn (User $user) => $this->assignUser($task, $user, $assignedBy));
    }

    /**
     * @param  Collection<int, int>  $taskIds
     * @return Collection<int, TaskAssignment>
     */
    private function assignmentsOutsideTarget(Collection $taskIds, ?Project $target, User $actor): Collection
    {
        return TaskAssignment::query()
            ->with('user:id,name')
            ->whereIn('task_id', $taskIds)
            ->whereNotIn('user_id', $this->assignableUsers($actor, $target)->select('users.id'))
            ->get();
    }

    public function assignUser(Task $task, User $user, ?User $assignedBy = null): void
    {
        if ($task->assignees()->where('users.id', $user->id)->exists()) {
            return;
        }

        $task->assignees()->attach($user->id, [
            'assigned_by' => $assignedBy?->id ?? $user->id,
            'assigned_at' => now(),
        ]);
        $task->addWatcher($user);

        app(ActivityRecorder::class)->task('task.assigned', $task, ['assignee' => $user->name], $assignedBy);
        app(NotificationDispatcher::class)->taskAssigned($task, $user, $assignedBy);
    }

    public function unassignUser(Task $task, User $user): void
    {
        if ($task->assignees()->detach($user->id) > 0) {
            app(ActivityRecorder::class)->task('task.unassigned', $task, ['assignee' => $user->name]);
        }
    }
}
