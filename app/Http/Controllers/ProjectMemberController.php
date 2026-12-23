<?php

namespace App\Http\Controllers;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Project;
use App\Models\User;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Project role overrides on the project page (P2-18, Q3, Q29, G12). A project role is admin,
 * member or viewer and sits on top of the team default; removing it goes back to the team
 * default. Only team members qualify and nobody is ever cut off below viewer. The project
 * route binding answers 404 to non-members.
 */
class ProjectMemberController extends Controller
{
    public function __construct(private readonly ProjectService $projects) {}

    public function update(Request $request, Project $project, int $member): RedirectResponse
    {
        $target = User::query()->findOrFail($member);

        $this->authorize('manageMembers', $project);

        $data = $request->validate([
            'role' => ['required', 'string', Rule::in([MemberRole::Admin->value, MemberRole::Member->value, MemberRole::Viewer->value])],
        ]);

        $this->assertTeamMember($project, $target);
        $this->authorize('setMemberRole', [$project, $target, $data['role']]);

        $this->projects->setMemberRole($project, $target, $data['role'], $request->user());

        $article = $data['role'] === 'admin' ? 'an' : 'a';

        return back()->with('status', "{$target->name} is now {$article} {$data['role']} on this project.");
    }

    public function destroy(Request $request, Project $project, int $member): RedirectResponse
    {
        $target = User::query()->findOrFail($member);

        $this->authorize('manageMembers', $project);
        $this->assertTeamMember($project, $target);
        $this->authorize('removeMemberOverride', [$project, $target]);

        $this->projects->removeMemberOverride($project, $target, $request->user());

        return back()->with('status', "{$target->name} is back to the team role on this project.");
    }

    private function assertTeamMember(Project $project, User $target): void
    {
        if ($project->team?->roleFor($target) === null) {
            throw ValidationException::withMessages(['member' => DenialReason::NotTeamMember->message()]);
        }
    }
}
