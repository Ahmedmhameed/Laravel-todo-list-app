<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A category belongs to a team (G15, Q9). A task has at most one, from its own team.
 */
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    /**
     * The set every new team starts with: name => colour.
     *
     * @var array<string, string>
     */
    public const DEFAULT_SET = [
        'Development' => '#6366f1',
        'Design' => '#ec4899',
        'Marketing' => '#f59e0b',
        'Research' => '#10b981',
        'Operations' => '#64748b',
    ];

    protected $fillable = [
        'team_id',
        'name',
        'description',
        'color',
    ];

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Get all tasks for this category.
     *
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
