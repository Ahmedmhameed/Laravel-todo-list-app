<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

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

        if (($data['status'] ?? null) === 'completed') {
            $data['completed_at'] = now();
        }

        return Task::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Task $task, array $data): Task
    {
        if (array_key_exists('status', $data) && $data['status'] === 'completed') {
            $data['completed_at'] = $task->completed_at ?? now();
        }

        if (array_key_exists('status', $data) && $data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        $task->update($data);

        return $task->fresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    public function restore(int $id): Task
    {
        $task = Task::withTrashed()->findOrFail($id);

        if ($task->trashed()) {
            $task->restore();
        }

        return $task;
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
    }

    public function unassignUser(Task $task, User $user): void
    {
        $task->assignees()->detach($user->id);
    }
}
