<?php

namespace App\Http\Controllers;

use App\Exceptions\UnconfirmedDeletionException;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Services\TeamService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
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

    /**
     * Archive is the default way to remove a team from use: read-only for everyone until
     * restored (Q24, Q27). Owners and admins only, through TeamPolicy::archive.
     */
    public function archive(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('archive', $team);

        $this->teams->archive($team);

        return back()->with('status', 'Team archived.');
    }

    /**
     * Bring an archived team back. Projects archived on their own stay archived.
     */
    public function restore(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('restore', $team);

        $this->teams->restore($team);

        return back()->with('status', 'Team restored.');
    }

    /**
     * Hard delete of an archived team. The request must carry the exact counts of tasks and
     * subtasks, trashed ones included (see deletionImpact). Wrong or missing counts change nothing.
     */
    public function destroy(Request $request, Team $team): RedirectResponse|JsonResponse
    {
        $this->authorize('delete', $team);

        $confirmation = $request->validate([
            'confirm_tasks' => ['required', 'integer', 'min:0'],
            'confirm_subtasks' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $this->teams->delete($team, [
                'tasks' => $confirmation['confirm_tasks'],
                'subtasks' => $confirmation['confirm_subtasks'],
            ]);
        } catch (UnconfirmedDeletionException $exception) {
            throw ValidationException::withMessages(['confirm_tasks' => $exception->getMessage()]);
        }

        $request->session()->flash('status', 'Team deleted.');

        return $request->expectsJson()
            ? response()->json(['redirect' => route('teams.index')])
            : redirect()->route('teams.index');
    }

    /**
     * The numbers and the text for the delete confirmation. Reads only.
     */
    public function deletionImpact(Request $request, Team $team): JsonResponse
    {
        $this->authorize('delete', $team);

        $impact = $this->teams->deletionImpact($team);

        return response()->json([...$impact->toArray(), 'message' => $impact->message('team', $team->name)]);
    }
}
