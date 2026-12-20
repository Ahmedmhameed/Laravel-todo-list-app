<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __construct(
        private readonly TeamService $teams
    ) {}

    public function index(Request $request): View
    {
        $teams = $this->teams->listForUser(
            $request->user(),
            $request->only(['search', 'per_page'])
        );

        return view('dashboard.teams', compact('teams'));
    }

    public function create(Request $request): View
    {
        return view('dashboard.teams', [
            'teams' => $this->teams->listForUser($request->user()),
        ]);
    }

    public function store(StoreTeamRequest $request): RedirectResponse
    {
        $this->teams->create($request->user(), $request->validated());

        return redirect()->route('teams.index')
            ->with('status', 'Team created.');
    }

    public function show(Request $request, Team $team): View
    {
        $this->authorize('view', $team);

        $team->load(['owner', 'members', 'projects', 'invitations.inviter', 'activityLogs']);

        return view('dashboard.team-workspace', compact('team'));
    }

    public function edit(Request $request, Team $team): View
    {
        $this->authorize('update', $team);

        $team->load(['owner', 'members', 'projects', 'invitations.inviter', 'activityLogs']);

        return view('dashboard.team-workspace', compact('team'));
    }

    public function update(UpdateTeamRequest $request, Team $team): RedirectResponse
    {
        $this->authorize('update', $team);

        $this->teams->update($team, $request->validated());

        return redirect()->route('teams.index')
            ->with('status', 'Team updated.');
    }

    public function destroy(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('delete', $team);

        $this->teams->delete($team);

        return redirect()->route('teams.index')
            ->with('status', 'Team deleted.');
    }
}
