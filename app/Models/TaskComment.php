<?php

namespace App\Models;

use App\Observers\TaskCommentObserver;
use Database\Factories\TaskCommentFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int|null $user_id null once the author's account is deleted
 */
#[ObservedBy(TaskCommentObserver::class)]
class TaskComment extends Model
{
    /** @use HasFactory<TaskCommentFactory> */
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'parent_id',
        'comment',
        'edited_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['edited_at' => 'datetime'];
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The author's name, or "deleted user" once the account is gone (G9).
     */
    public function authorName(): string
    {
        return $this->user->name ?? 'deleted user';
    }

    /**
     * @return BelongsTo<TaskComment, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(TaskComment::class, 'parent_id');
    }

    /**
     * @return HasMany<TaskComment, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(TaskComment::class, 'parent_id');
    }
}
