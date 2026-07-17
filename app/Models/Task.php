<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'assignee_id',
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
            'due_date' => 'datetime',
            'start_date' => 'datetime',
            'estimated_hours' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the task.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user the task is assigned to.
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Get the category that owns the task.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_task_id');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_task_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class);
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'task_assignments'
        )->withPivot('assigned_by', 'assigned_at')
            ->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    public function checklist(): HasMany
    {
        return $this->hasMany(Checklist::class);
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(
            Label::class,
            'task_labels'
        )->withTimestamps();
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Determine whether the given user may manage (edit/delete) this task.
     *
     * An independent task (no project) is fully manageable by its creator.
     * A project task is manageable by anyone who is a member of that project.
     */
    public function canBeManagedBy(User $user): bool
    {
        if ($this->project_id === null) {
            return $this->user_id === $user->id;
        }

        return $this->project
            && $this->project->relationLoaded('members')
            && $this->project->members->contains('id', $user->id);
    }
}
