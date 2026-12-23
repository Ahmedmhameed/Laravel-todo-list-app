<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Services\Display;
use App\Services\ProgressService;
use App\Services\TaskService;
use Database\Factories\TaskFactory;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'progress_percentage',
        'due_date',
        'start_date',
        'estimated_hours',
        'priority',
        'status',
        'completed_at',
        'user_id',
        'project_id',
        'category_id',
        'parent_task_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
            'priority' => TaskPriority::class,
            'progress_percentage' => 'integer',
            'start_date' => 'datetime',
            'estimated_hours' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * A calendar date (G30): stored as `Y-m-d`, read as that day at midnight. It has no timezone,
     * so never convert it.
     *
     * @return Attribute<Carbon|null, DateTimeInterface|string|null>
     */
    protected function dueDate(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?Carbon => $value === null ? null : Carbon::createFromFormat('!Y-m-d', substr($value, 0, 10), 'UTC'),
            set: fn (DateTimeInterface|string|null $value): ?string => blank($value) ? null : ($value instanceof DateTimeInterface ? $value : Carbon::parse($value))->format('Y-m-d'),
        );
    }

    /**
     * Get the user that owns the task.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category that owns the task.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    /** The deepest level a subtask may sit at: task, subtask, sub-subtask (G17). */
    public const MAX_DEPTH = 3;

    /**
     * 1 for a top-level task, 2 for its subtask, 3 for a sub-subtask.
     */
    public function depth(): int
    {
        $depth = 1;
        $parentId = $this->parent_task_id;

        while ($parentId !== null && $depth < 50) {
            $depth++;
            $parentId = static::withTrashed()->whereKey($parentId)->value('parent_task_id');
        }

        return $depth;
    }

    /**
     * How many levels sit below this task (0 without subtasks), trashed ones included.
     */
    public function levelsBelow(): int
    {
        $levels = 0;
        $ids = [$this->id];

        while ($ids !== [] && $levels < 50) {
            $ids = static::withTrashed()->whereIn('parent_task_id', $ids)->pluck('id')->all();
            $levels += $ids === [] ? 0 : 1;
        }

        return $levels;
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_task_id');
    }

    /**
     * @return HasMany<TaskAssignment, $this>
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'task_assignments'
        )->withPivot('assigned_by', 'assigned_at')
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function watchers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_watchers')->withTimestamps();
    }

    /**
     * Start watching. Safe to repeat, also when two requests arrive together (G21).
     */
    public function addWatcher(User $user): void
    {
        TaskWatcher::query()->firstOrCreate(['task_id' => $this->id, 'user_id' => $user->id]);
    }

    /**
     * The one definition of overdue (G26): open, and due before the viewer's today (G29). A
     * task due today is not overdue. Returned as SQL so a single aggregate can count with it.
     *
     * @return array{0: string, 1: array{0: string, 1: string}}
     */
    public static function overdueCondition(): array
    {
        return ['status <> ? and due_date < ?', [TaskStatus::Completed->value, Display::today()->toDateString()]];
    }

    /**
     * @param  Builder<Task>  $query
     */
    public function scopeOverdue(Builder $query): void
    {
        $query->whereRaw(...self::overdueCondition());
    }

    /**
     * The same rule for a loaded task.
     */
    public function isOverdue(): bool
    {
        return $this->status !== TaskStatus::Completed && $this->due_date !== null && $this->due_date->toDateString() < Display::today()->toDateString();
    }

    /**
     * @return HasMany<TaskComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Loads the checklist and subtask counts that the progress roll-up (G14, G17) reads, so lists need no
     * query per task.
     *
     * @param  Builder<Task>  $query
     */
    public function scopeWithChecklistCounts(Builder $query): void
    {
        $query->withCount([
            'checklist',
            'checklist as checklist_done_count' => fn (Builder $items) => $items->where('completed', true),
            'subtasks',
            'subtasks as subtasks_done_count' => fn (Builder $subtasks) => $subtasks->where('status', TaskStatus::Completed),
        ]);
    }

    /**
     * @return HasMany<Checklist, $this>
     */
    public function checklist(): HasMany
    {
        return $this->hasMany(Checklist::class)->orderBy('order')->orderBy('id');
    }

    /**
     * G14: with checklist items the progress is the share of completed items and the stored
     * manual value is ignored (never overwritten). Without items the stored value is used.
     * The counts come from `withCount` when the list loaded them, else from one query.
     *
     * @return Attribute<int, int>
     */
    protected function progressPercentage(): Attribute
    {
        return Attribute::get(function ($value): int {
            $totals = app(ProgressService::class)->forTask($this, (int) $value);

            return $totals['percent'];
        });
    }

    /**
     * @return BelongsToMany<Label, $this>
     */
    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(
            Label::class,
            'task_labels'
        )->withTimestamps();
    }

    /**
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Whether the user may edit or delete this task. Delegates to TaskPolicy
     * and is used by views to decide which action buttons to render.
     */
    public function canBeManagedBy(User $user): bool
    {
        return $user->can('update', $this) || $user->can('delete', $this);
    }

    /**
     * Category and labels for the chips and the tag pickers (G15). Needs `labels` and `category` loaded in lists.
     *
     * @return array{category_name: string|null, category_color: string|null, label_ids: array<int, int>, labels: array<int, array{id: int, name: string, color: string}>}
     */
    public function tagPayload(): array
    {
        return [
            'category_name' => $this->category?->name,
            'category_color' => $this->category?->color,
            'label_ids' => $this->labels->pluck('id')->all(),
            'labels' => $this->labels->map(fn (Label $label): array => ['id' => $label->id, 'name' => $label->name, 'color' => $label->color])->all(),
        ];
    }

    /**
     * The data the task dialogs (details, edit, delete) read from a row's `data-task`.
     * Needs `assignees` and `project` loaded to avoid extra queries.
     *
     * @return array<string, mixed>
     */
    public function dialogPayload(User $viewer): array
    {
        $first = $this->assignees->first();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status->value,
            'priority' => $this->priority->value,
            'progress' => $this->progress_percentage,
            'project_id' => $this->project_id,
            'project_name' => $this->project?->name,
            'assignee_name' => $first?->name,
            'assignee_initials' => $first?->initials(),
            'assignee_avatar_url' => $first?->avatarUrl(),
            'category_id' => $this->category_id,
            ...$this->tagPayload(),
            'parent_task_id' => $this->parent_task_id,
            'assignee_ids' => $this->assignees->pluck('id')->all(),
            'start_date' => Display::format($this->start_date, 'Y-m-d'),
            'due_date' => $this->due_date?->format('Y-m-d'),
            // What the details dialog shows; the two above feed the edit form (G52).
            'start_date_label' => Display::date(Display::local($this->start_date)),
            'due_date_label' => Display::date($this->due_date),
            'estimated_hours' => $this->estimated_hours,
            'canManage' => $this->canBeManagedBy($viewer),
        ];
    }

    /**
     * Soft-deleting a task soft-deletes its subtasks, nested ones included, and
     * marks each with the task that caused it. Restoring a task restores only the
     * subtasks marked with its id, so a subtask deleted earlier stays deleted (Q20).
     */
    protected static function booted(): void
    {
        static::deleted(function (Task $task): void {
            if ($task->isForceDeleting()) {
                return;
            }

            $task->subtasks()->get()->each(function (Task $subtask) use ($task): void {
                $subtask->forceFill(['deleted_with_task_id' => $task->id])->saveQuietly();
                $subtask->delete();
            });
        });

        static::restoring(function (Task $task): void {
            $task->deleted_with_task_id = null;
        });

        static::restored(function (Task $task): void {
            static::onlyTrashed()
                ->where('deleted_with_task_id', $task->id)
                ->get()
                ->each(fn (Task $subtask) => $subtask->restore());
        });
    }

    /**
     * Same visibility scope for routes that bind trashed tasks (`->withTrashed()`).
     *
     * @param  mixed  $value
     * @param  string|null  $field
     */
    public function resolveSoftDeletableRouteBinding($value, $field = null): ?Model
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return null;
        }

        return app(TaskService::class)->queryForUser($user)->withTrashed()
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }

    /**
     * Resolve route bindings through the visibility scope so records the user
     * cannot access answer 404 instead of leaking their existence.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     */
    public function resolveRouteBinding($value, $field = null): ?Model
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return null;
        }

        return app(TaskService::class)->queryForUser($user)
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }
}
