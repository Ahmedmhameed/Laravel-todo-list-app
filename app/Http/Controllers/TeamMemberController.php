<?php

namespace App\Http\Controllers;

use App\Enums\MemberRole;
use App\Exceptions\LastOwnerException;
use App\Exceptions\OwnershipTransferException;
use App\Models\Team;
use App\Models\User;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Member management on the team page (P2-03, Q5, Q18, Q22, Q29): change a role, remove a
 * member, leave, transfer ownership. There is no direct "add member": people join through
 * invitations (P2-04, Q6). Every action asks TeamPolicy, so the page can show the same
 * answer as a disabled control (Q26). A team member keeps viewer access to every project of
 * the team (Q29), so nothing here removes someone from a single project.
 */
class TeamMemberController extends Controller
{
    public function __construct(
        private readonly TeamService $teams
    ) {}

    /**
     * Change the role of a member or viewer. Only the owner makes or changes admins.
     */
    public function update(Request $request, Team $team, int $member): RedirectResponse
    {
        $target = $this->memberOf($team, $member);

        // G47: who may act comes first; the role asked for is checked once it has been read.
        $this->authorize('changeRole', [$team, $target]);

        $data = $request->validate([
            'role' => ['required', 'string', Rule::in([MemberRole::Admin->value, MemberRole::Member->value, MemberRole::Viewer->value])],
        ]);

        $this->authorize('changeRole', [$team, $target, $data['role']]);

        try {
            $this->teams->updateMemberRole($team, $target, $data['role']);
        } catch (LastOwnerException $exception) {
            throw ValidationException::withMessages(['role' => $exception->getMessage()]);
        }

        $article = $data['role'] === 'admin' ? 'an' : 'a';

        return back()->with('status', "{$target->name} is now {$article} {$data['role']}.");
    }

    /**
     * Remove a member or viewer. Their project memberships and assignments in this team's
     * projects are cancelled, their tasks stay (Q18). Removing an admin is owner-only.
     */
    public function destroy(Request $request, Team $team, int $member): RedirectResponse
    {
        $target = $this->memberOf($team, $member);

        $this->authorize('removeMember', [$team, $target]);

        try {
            $this->teams->removeMember($team, $target);
        } catch (LastOwnerException $exception) {
            throw ValidationException::withMessages(['member' => $exception->getMessage()]);
        }

        return back()->with('status', "{$target->name} was removed from the team.");
    }

    /**
     * A non-owner leaves a team that is not archived. The owner must transfer first (Q5).
     */
    public function leave(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('leave', $team);

        try {
            $this->teams->leave($team, $request->user());
        } catch (LastOwnerException $exception) {
            throw ValidationException::withMessages(['team' => $exception->getMessage()]);
        }

        return redirect()->route('teams.index')->with('status', 'You left the team.');
    }

    /**
     * Hand the team to an existing member. The old owner becomes an admin (Q22).
     */
    public function transfer(Request $request, Team $team): RedirectResponse
    {
        $this->authorize('transferOwnership', $team);

        $data = $request->validate([
            'user_id' => ['required', 'integer'],
        ]);

        $target = $team->members()->where('users.id', $data['user_id'])->first()
            ?? ($team->owner_id === (int) $data['user_id'] ? $team->owner : null);

        $this->authorize('transferOwnership', [$team, $target]);

        if ($target === null) {
            throw ValidationException::withMessages(['user_id' => 'Ownership can only go to an existing member of the team.']);
        }

        try {
            $this->teams->transferOwnership($team, $target, $request->user());
        } catch (OwnershipTransferException $exception) {
            throw ValidationException::withMessages(['user_id' => $exception->getMessage()]);
        }

        return back()->with('status', "{$target->name} is now the owner.");
    }

    /**
     * A person who belongs to the team, or 404.
     */
    private function memberOf(Team $team, int $userId): User
    {
        return $team->members()->where('users.id', $userId)->firstOrFail();
    }
}
