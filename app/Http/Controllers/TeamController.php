<?php

namespace App\Http\Controllers;

use App\Exceptions\UnconfirmedDeletionException;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use App\Models\Team;
use App\Services\ProgressService;
use App\Services\ProjectService;
use App\Services\TeamService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __construct(
        private readonly TeamService $teams,
        private readonly ProjectService $projects,
        private readonly ProgressService $progress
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

        return $this->workspace($request, $team);
    }

    public function edit(Request $request, Team $team): View
    {
        $this->authorize('update', $team);

        return $this->workspace($request, $team);
    }

    /**
     * The team workspace (P2-02): the projects the user can see in this team with their
     * G11 progress, the team's own progress, and its members with their roles.
     */
    private function workspace(Request $request, Team $team): View
    {
        $team->load(['owner', 'members']);

        $projects = $this->projects->queryForUser($request->user())
            ->where('team_id', $team->id)
            ->withTaskProgress()
            ->orderBy('name')
            ->get();

        return view('dashboard.team-workspace', [
            'team' => $team,
            'projects' => $projects,
            'progress' => $this->progress,
            'teamProgress' => $this->progress->forTeam($team),
        ]);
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
