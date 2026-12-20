<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\Team;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projects
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $projects = $this->projects->listForUser(
            $request->user(),
            $request->only(['team_id', 'status', 'search', 'per_page'])
        );

        $teams = Team::query()
            ->where('owner_id', $user->id)
            ->orWhereHas('members', fn ($q) => $q->where('users.id', $user->id))
            ->orderBy('name')
            ->get();

        return view('dashboard.projects', compact('projects', 'teams'));
    }

    public function create(Request $request): View
    {
        $teams = Team::query()
            ->where('owner_id', $request->user()->id)
            ->orWhereHas('members', fn ($q) => $q->where('users.id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('dashboard.projects', [
            'projects' => $this->projects->listForUser($request->user()),
            'teams' => $teams,
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $team = Team::query()->findOrFail($request->validated('team_id'));

        $this->projects->create($request->user(), $team, $request->validated());

        return redirect()->route('projects.index')
            ->with('status', 'Project created.');
    }

    public function show(Request $request, Project $project): View
    {
        $this->authorize('view', $project);

        $project->load(['team', 'creator', 'members', 'tasks.assignees', 'activityLogs']);

        return view('dashboard.project-workspace', compact('project'));
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorize('update', $project);

        $project->load(['team', 'creator', 'members', 'tasks.assignees', 'activityLogs']);

        $teams = Team::query()
            ->where('owner_id', $request->user()->id)
            ->orWhereHas('members', fn ($q) => $q->where('users.id', $request->user()->id))
            ->orderBy('name')
            ->get();

        return view('dashboard.project-workspace', compact('project', 'teams'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->projects->update($project, $request->validated());

        return redirect()->route('projects.index')
            ->with('status', 'Project updated.');
    }

    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('delete', $project);

        $this->projects->delete($project);

        return redirect()->route('projects.index')
            ->with('status', 'Project deleted.');
    }
}
