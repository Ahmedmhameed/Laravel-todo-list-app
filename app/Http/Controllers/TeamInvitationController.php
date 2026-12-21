<?php

namespace App\Http\Controllers;

use App\Mail\TeamInvitationMail;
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

    public function store(Request $request, Team $team): RedirectResponse
    {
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
