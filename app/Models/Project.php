<?php

namespace App\Models;

use App\Enums\MemberRole;
use App\Enums\TaskStatus;
use App\Services\ProjectService;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int|null $top_level_tasks_count loaded by withTaskProgress
 * @property-read int|null $completed_top_level_tasks_count loaded by withTaskProgress
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /**
     * The accent colours Create Project offers, as the classes that paint them (G49).
     */
    public const ACCENTS = [
        'primary' => 'bg-primary text-on-primary',
        'secondary' => 'bg-secondary text-on-secondary',
        'tertiary' => 'bg-tertiary text-on-tertiary',
        'error' => 'bg-error text-on-error',
        'emerald' => 'bg-emerald-400 text-black',
        'amber' => 'bg-amber-400 text-black',
    ];

    public function accentClass(): ?string
    {
        return self::ACCENTS[$this->color] ?? null;
    }

    /**
     * A stored hex colour, or null for anything else.
     */
    public function accentHex(): ?string
    {
        return preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', (string) $this->color) === 1 ? $this->color : null;
    }

    protected $fillable = [
        'team_id',
        'name',
        'slug',
        'description',
        'color',
        'icon',
        'status',
        'start_date',
        'due_date',
        'completed_at',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    /**
     * @var array<int, MemberRole|null>
     */
    private array $roleCache = [];

    /**
     * Reloading the model also forgets the roles it has already resolved.
     */
    public function refresh(): static
    {
        $this->roleCache = [];

        return parent::refresh();
    }

    /**
     * Effective role: a project role overrides the team role, which is the default. Without a
     * current team membership there is no role (G42); `created_by` is history, not access.
     */
    public function roleFor(User $user): ?MemberRole
    {
        if (array_key_exists($user->id, $this->roleCache)) {
            return $this->roleCache[$user->id];
        }

        $role = $this->team?->roleFor($user);

        if ($role !== null && ($projectRole = $this->memberships()->where('user_id', $user->id)->value('role')) !== null) {
            $role = MemberRole::from($projectRole);
        }

        return $this->roleCache[$user->id] = $role;
    }

    /**
     * The projects a user has a role on: those of the teams they currently own or belong to.
     * The query form of `roleFor() !== null`, and the only one (G42).
     *
     * @param  Builder<Project>  $query
     */
    public function scopeAccessibleBy(Builder $query, User $user): void
    {
        $query->whereHas('team', fn (Builder $team) => $team->where(fn (Builder $q) => $q
            ->where('owner_id', $user->id)
            ->orWhereHas('members', fn (Builder $members) => $members->where('users.id', $user->id))));
    }

    /**
     * Archived on its own (`archived_at`), ignoring the team.
     */
    public function isArchivedItself(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * Read-only (Q27): archived itself, or inside an archived team.
     */
    public function isArchived(): bool
    {
        return $this->isArchivedItself() || ($this->team?->isArchived() ?? false);
    }

    /**
     * Adds the counts `ProgressService::forListedProject` reads: live top-level tasks, and
     * how many of them are completed (G11). Soft-deleted tasks never count.
     *
     * @param  Builder<Project>  $query
     */
    public function scopeWithTaskProgress(Builder $query): void
    {
        $query->withCount([
            'tasks as top_level_tasks_count' => fn (Builder $tasks) => $tasks->whereNull('parent_task_id'),
            'tasks as completed_top_level_tasks_count' => fn (Builder $tasks) => $tasks
                ->whereNull('parent_task_id')
                ->where('status', TaskStatus::Completed),
        ]);
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<ProjectMember, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'project_members'
        )->withPivot('role')
            ->withTimestamps();
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * @return HasMany<Event, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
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

        return app(ProjectService::class)->queryForUser($user)
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }
}
