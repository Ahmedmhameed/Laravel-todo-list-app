<?php

namespace App\Models;

use App\Enums\MemberRole;
use App\Services\TeamService;
use Database\Factories\TeamFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    /** @use HasFactory<TeamFactory> */
    use HasFactory;

    /**
     * The stored colour as CSS, with a text colour that reads on it (G51). A theme name or a hex
     * value; anything else gets the default.
     */
    public function colorStyle(): string
    {
        $color = (string) $this->color;

        [$background, $text] = match (true) {
            in_array($color, ['primary', 'secondary', 'tertiary', 'error'], true) => ["var(--color-{$color})", "var(--color-on-{$color})"],
            preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $color) === 1 => [$color, '#ffffff'],
            default => ['#6366f1', '#ffffff'],
        };

        return "background-color: {$background}; color: {$text}";
    }

    protected $fillable = [
        'name',
        'slug',
        'description',
        'avatar',
        'owner_id',
        'color',
        'is_personal',
    ];

    protected $casts = [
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
        $this->forgetRoleCache();

        return parent::refresh();
    }

    /**
     * Drop the roles resolved so far, after membership or ownership changed.
     */
    public function forgetRoleCache(): void
    {
        $this->roleCache = [];
    }

    /**
     * The user's role in this team, or null for a non-member. The owner column wins over the pivot.
     */
    public function roleFor(User $user): ?MemberRole
    {
        if (array_key_exists($user->id, $this->roleCache)) {
            return $this->roleCache[$user->id];
        }

        if ($this->owner_id === $user->id) {
            return $this->roleCache[$user->id] = MemberRole::Owner;
        }

        $role = $this->memberships()->where('user_id', $user->id)->value('role');

        return $this->roleCache[$user->id] = $role === null ? null : MemberRole::from($role);
    }

    /**
     * An archived team and everything in it is read-only until it is restored (Q27).
     */
    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * @return HasMany<TeamMember, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'team_members'
        )->withPivot('role', 'joined_at')
            ->withTimestamps();
    }

    /**
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * @return HasMany<Category, $this>
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Gives a team the default categories (G15). TeamService::create calls it for every team made in the app; the factory only does it with `withDefaultCategories()`. Safe to call again: names it already has are kept.
     */
    public function seedDefaultCategories(): void
    {
        foreach (Category::DEFAULT_SET as $name => $color) {
            $this->categories()->firstOrCreate(['name' => $name], ['color' => $color]);
        }
    }

    /**
     * @return HasMany<Label, $this>
     */
    public function labels(): HasMany
    {
        return $this->hasMany(Label::class);
    }

    /**
     * @return HasMany<Invitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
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

        return app(TeamService::class)->queryForUser($user)
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }
}
