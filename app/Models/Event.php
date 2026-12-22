<?php

namespace App\Models;

use App\Services\Display;
use App\Services\EventService;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'team_id',
        'project_id',
        'created_by',
        'title',
        'description',
        'start',
        'end',
        'all_day',
    ];

    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
        'all_day' => 'boolean',
    ];

    /**
     * No team and no project: seen and changed by its creator only (G22).
     */
    public function isPersonal(): bool
    {
        return $this->team_id === null && $this->project_id === null;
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

        return app(EventService::class)->queryForUser($user)
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * When the event starts on the viewer's wall clock (G29). An all day event is a calendar
     * date, the same everywhere.
     */
    public function localStart(): Carbon
    {
        return $this->all_day ? $this->start->copy() : Display::local($this->start);
    }

    public function localEnd(): Carbon
    {
        return $this->all_day ? $this->end->copy() : Display::local($this->end);
    }
}
