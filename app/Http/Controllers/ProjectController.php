<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Exceptions\UnconfirmedDeletionException;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Models\Team;
use App\Services\ProgressService;
use App\Services\ProjectService;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private readonly ProjectService $projects,
        private readonly TaskService $tasks,
        private readonly ProgressService $progress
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

        return $this->workspace($request, $project);
    }

    public function edit(Request $request, Project $project): View
    {
        $this->authorize('update', $project);

        return $this->workspace($request, $project);
    }

    /**
     * The project workspace (P2-01): live top-level tasks the user can see, grouped by status,
     * the members with their effective role, and the G11 progress.
     */
    private function workspace(Request $request, Project $project): View
    {
        $user = $request->user();
        $project->load(['team.owner', 'creator']);

        $tasks = $this->tasks->queryForUser($user)
            ->where('project_id', $project->id)
            ->whereNull('parent_task_id')
            ->with(['assignees', 'project', 'labels', 'category'])
            ->withChecklistCounts()
            ->withCount('subtasks')
            ->orderByRaw('due_date IS NULL')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        return view('dashboard.project-workspace', [
            'project' => $project,
            'tasksByStatus' => collect(TaskStatus::cases())->mapWithKeys(
                fn (TaskStatus $status): array => [$status->value => $tasks->where('status', $status)->values()]
            ),
            'members' => $this->projects->membersWithRoles($project),
            'progress' => $this->progress->forProject($project),
            'users' => $this->tasks->assignableUsers($user, $project)->orderBy('name')->get(),
            'categories' => $project->team->categories()->orderBy('name')->get(),
            'labels' => $project->team->labels()->orderBy('name')->get(),
            'statuses' => TaskStatus::cases(),
            'priorities' => TaskPriority::cases(),
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        $this->projects->update($project, $request->validated());

        return redirect()->route('projects.index')
            ->with('status', 'Project updated.');
    }

    /**
     * Archive the project: read-only for everyone until restored (Q24, Q27). Owners and
     * admins only, through ProjectPolicy::archive.
     */
    public function archive(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('archive', $project);

        $this->projects->archive($project);

        return back()->with('status', 'Project archived.');
    }

    /**
     * Bring an archived project back. Refused while its team is archived.
     */
    public function restore(Request $request, Project $project): RedirectResponse
    {
        $this->authorize('restore', $project);

        $this->projects->restore($project);

        return back()->with('status', 'Project restored.');
    }

    /**
     * Hard delete of an archived project. The request must carry the exact counts of tasks and
     * subtasks, trashed ones included (see deletionImpact). Wrong or missing counts change nothing.
     */
    public function destroy(Request $request, Project $project): RedirectResponse|JsonResponse
    {
        $this->authorize('delete', $project);

        $confirmation = $request->validate([
            'confirm_tasks' => ['required', 'integer', 'min:0'],
            'confirm_subtasks' => ['required', 'integer', 'min:0'],
        ]);

        try {
            $this->projects->delete($project, [
                'tasks' => $confirmation['confirm_tasks'],
                'subtasks' => $confirmation['confirm_subtasks'],
            ]);
        } catch (UnconfirmedDeletionException $exception) {
            throw ValidationException::withMessages(['confirm_tasks' => $exception->getMessage()]);
        }

        $request->session()->flash('status', 'Project deleted.');

        return $request->expectsJson()
            ? response()->json(['redirect' => route('projects.index')])
            : redirect()->route('projects.index');
    }

    /**
     * The numbers and the text for the delete confirmation. Reads only.
     */
    public function deletionImpact(Request $request, Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $impact = $this->projects->deletionImpact($project);

        return response()->json([...$impact->toArray(), 'message' => $impact->message('project', $project->name)]);
    }
}
