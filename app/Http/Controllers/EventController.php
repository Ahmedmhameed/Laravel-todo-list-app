<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Calendar events (P2-13, G22). The event binding is the visibility scope, and so is the
 * lookup of a new event's team or project, so a non-member gets 404. EventPolicy decides the rest.
 */
class EventController extends Controller
{
    public function __construct(private readonly TeamService $teams, private readonly ProjectService $projects) {}

    public function show(Event $event): View
    {
        return view('events.show', ['event' => $event->load(['team', 'project.team', 'creator'])]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        [$kind, $id] = array_pad(explode(':', $request->validated('scope')), 2, null);
        $user = $request->user();

        $project = $kind === 'project' ? $this->projects->queryForUser($user)->findOrFail((int) $id) : null;
        $team = $kind === 'team' ? $this->teams->queryForUser($user)->findOrFail((int) $id) : null;

        $this->authorize('create', [Event::class, $team, $project]);

        Event::create([
            ...$request->eventData(),
            'team_id' => $project?->team_id ?? $team?->id,
            'project_id' => $project?->id,
            'created_by' => $user->id,
        ]);

        return back()->with('status', 'Event created.');
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $this->authorize('update', $event);

        $event->update($request->eventData());

        return back()->with('status', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);

        $event->delete();

        return back()->with('status', 'Event deleted.');
    }
}
