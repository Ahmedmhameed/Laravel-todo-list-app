<?php

namespace App\Http\Requests\Concerns;

use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Validation\Validator;

/**
 * Ownership checks for the foreign ids a task form can carry: the project, the
 * parent task and the assignees. `exists` rules only prove a row exists, these
 * prove the current user may actually use it.
 */
trait ValidatesTaskRelations
{
    protected function validateTaskRelations(Validator $validator, ?Task $current = null): void
    {
        $user = $this->user();

        // Users who may only change status/progress have these fields discarded by the controller.
        if ($current !== null && $user->cannot('update', $current)) {
            return;
        }

        $errors = $validator->errors();
        $submitsProject = $this->has('project_id');
        $projectId = $submitsProject ? $this->input('project_id') : $current?->project_id;
        $projectId = filled($projectId) ? (int) $projectId : null;
        $project = $projectId === null ? null : Project::query()->find($projectId);

        if ($submitsProject && $projectId !== $current?->project_id && ! $errors->has('project_id')) {
            if ($project === null || $user->cannot('createTask', $project)) {
                $errors->add('project_id', 'You cannot add tasks to this project.');

                return;
            }
        }

        $this->validateParentTask($validator, $current, $projectId);
        $this->validateAssignees($validator, $current, $project);
    }

    private function validateParentTask(Validator $validator, ?Task $current, ?int $projectId): void
    {
        if (! $this->filled('parent_task_id') || $validator->errors()->has('parent_task_id')) {
            return;
        }

        $parentId = (int) $this->input('parent_task_id');

        if ($parentId === $current?->parent_task_id) {
            return;
        }

        $parent = app(TaskService::class)->queryForUser($this->user())->find($parentId);

        if ($parent === null
            || $parent->project_id !== $projectId
            || $this->isSelfOrDescendant($parent, $current)) {
            $validator->errors()->add('parent_task_id', 'This task cannot be used as a parent.');
        }
    }

    /**
     * Walk up from the candidate parent to make sure it is not the task itself or one of its descendants.
     */
    private function isSelfOrDescendant(Task $candidate, ?Task $current): bool
    {
        if ($current === null) {
            return false;
        }

        $node = $candidate;

        for ($depth = 0; $node !== null && $depth < 50; $depth++) {
            if ($node->id === $current->id) {
                return true;
            }

            $node = $node->parent_task_id ? Task::query()->find($node->parent_task_id) : null;
        }

        return false;
    }

    private function validateAssignees(Validator $validator, ?Task $current, ?Project $project): void
    {
        $submitted = $this->input('assignee_ids');

        if (! is_array($submitted) || $submitted === []) {
            return;
        }

        $alreadyAssigned = $current === null
            ? collect()
            : $current->assignees()->pluck('users.id');

        $candidates = collect($submitted)
            ->filter(fn ($id, $index): bool => filled($id) && ! $validator->errors()->has("assignee_ids.{$index}"))
            ->map(fn ($id): int => (int) $id)
            ->reject(fn (int $id): bool => $alreadyAssigned->contains($id));

        $allowed = app(TaskService::class)
            ->assignableUsers($this->user(), $project)
            ->whereIn('users.id', $candidates->all())
            ->pluck('users.id');

        foreach ($submitted as $index => $id) {
            if ($candidates->contains((int) $id) && ! $allowed->contains((int) $id)) {
                $validator->errors()->add("assignee_ids.{$index}", 'This user cannot be assigned to the task.');
            }
        }
    }
}
