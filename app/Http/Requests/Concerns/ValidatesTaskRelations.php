<?php

namespace App\Http\Requests\Concerns;

use App\Models\Category;
use App\Models\Label;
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

        // Users who may only change status/progress have these fields discarded by the controller,
        // except the project: a different one is refused, never dropped silently (G41).
        if ($current !== null && $user->cannot('update', $current)) {
            $sent = $this->filled('project_id') ? (int) $this->input('project_id') : null;

            if ($this->has('project_id') && $sent !== $current->project_id) {
                $validator->errors()->add('project_id', 'Only someone who can edit this task can change its project.');
            }

            return;
        }

        $errors = $validator->errors();
        $submitsProject = $this->has('project_id');
        $projectId = $submitsProject ? $this->input('project_id') : $current?->project_id;
        $projectId = filled($projectId) ? (int) $projectId : null;
        $project = $projectId === null ? null : Project::query()->find($projectId);

        if ($submitsProject && $projectId !== null && $projectId !== $current?->project_id && ! $errors->has('project_id')) {
            if ($project === null || $user->cannot('createTask', $project)) {
                $errors->add('project_id', 'You cannot add tasks to this project.');

                return;
            }
        }

        $moving = $current !== null && $submitsProject && $projectId !== $current->project_id;

        $this->validateTags($validator, $project);
        $this->validateParentTask($validator, $current, $projectId, $moving);
        $this->validateAssignees($validator, $current, $project);
    }

    /**
     * G15: a task takes the category and labels of its own team only, so an independent
     * task, which has no team, takes none.
     */
    private function validateTags(Validator $validator, ?Project $project): void
    {
        $errors = $validator->errors();
        $teamId = $project?->team_id;

        if ($this->filled('category_id') && ! $errors->has('category_id')
            && ($teamId === null || ! Category::query()->whereKey($this->input('category_id'))->where('team_id', $teamId)->exists())) {
            $errors->add('category_id', 'Pick a category of this project\'s team.');
        }

        foreach ((array) $this->input('label_ids', []) as $index => $labelId) {
            if ($labelId === null || $labelId === '') {
                continue;
            }

            if ($teamId === null || ! Label::query()->whereKey($labelId)->where('team_id', $teamId)->exists()) {
                $errors->add("label_ids.{$index}", 'Pick labels of this project\'s team.');
            }
        }
    }

    /**
     * A subtask lives in its parent's project (Q19), so a new or changed parent must
     * be in the task's project, and a task that keeps its parent cannot move alone.
     */
    private function validateParentTask(Validator $validator, ?Task $current, ?int $projectId, bool $moving): void
    {
        $parentId = $this->has('parent_task_id')
            ? ($this->filled('parent_task_id') ? (int) $this->input('parent_task_id') : null)
            : $current?->parent_task_id;

        if ($parentId === null || $validator->errors()->has('parent_task_id')) {
            return;
        }

        if ($parentId === $current?->parent_task_id) {
            if ($moving && Task::withTrashed()->find($parentId)?->project_id !== $projectId) {
                $validator->errors()->add('project_id', "A subtask stays in its parent's project. Move the parent instead, or detach the subtask first.");
            }

            return;
        }

        $parent = app(TaskService::class)->queryForUser($this->user())->find($parentId);

        if ($parent === null
            || $parent->project_id !== $projectId
            || $this->isSelfOrDescendant($parent, $current)) {
            $validator->errors()->add('parent_task_id', 'This task cannot be used as a parent.');

            return;
        }

        // G17: the new parent's level, this task, and everything below it must fit in three levels.
        if ($parent->depth() + 1 + ($current?->levelsBelow() ?? 0) > Task::MAX_DEPTH) {
            $validator->errors()->add('parent_task_id', 'Subtasks go three levels deep at most: task, subtask, sub-subtask.');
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
