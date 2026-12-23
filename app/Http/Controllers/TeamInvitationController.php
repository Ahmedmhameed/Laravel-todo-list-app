<?php

namespace App\Http\Controllers;

use App\Mail\TeamInvitationMail;
use App\Models\Invitation;
use App\Models\Team;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

/**
 * The sending side of invitations on the team page (P2-04, Q6, Q22). The policy decides who
 * may invite which role; the team route binding already answers 404 to non-members.
 */
class TeamInvitationController extends Controller
{
    public function __construct(private readonly TeamService $teams) {}

    public function resend(Team $team, Invitation $invitation): RedirectResponse
    {
        abort_unless($invitation->team_id === $team->id, 404);
        $this->authorize('resendInvitation', [$team, $invitation]);

        $invitation = $this->teams->resendInvitation($invitation, request()->user());

        Mail::to($invitation->email)->send(new TeamInvitationMail($invitation, $invitation->plainToken));

        return back()->with('status', "Invitation resent to {$invitation->email}.");
    }

    public function revoke(Team $team, Invitation $invitation): RedirectResponse
    {
        abort_unless($invitation->team_id === $team->id, 404);
        $this->authorize('revokeInvitation', [$team, $invitation]);

        $this->teams->revokeInvitation($invitation, request()->user());

        return back()->with('status', "Invitation to {$invitation->email} revoked.");
    }

    public function store(Request $request, Team $team): RedirectResponse
    {
        // G47: who may invite comes first; the role asked for is checked once it has been read.
        $this->authorize('invite', $team);

        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
            'role' => ['required', Rule::in(['admin', 'member', 'viewer'])],
        ]);

        $this->authorize('invite', [$team, $data['role']]);

        $invitation = $this->teams->invite($team, $data['email'], $request->user(), $data['role']);

        Mail::to($invitation->email)->send(new TeamInvitationMail($invitation, $invitation->plainToken));

        return back()->with('status', "Invitation sent to {$invitation->email}.");
    }
}
