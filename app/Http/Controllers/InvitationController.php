<?php

namespace App\Http\Controllers;

use App\Exceptions\InvitationException;
use App\Models\Invitation;
use App\Services\TeamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * The invited person's side of an invitation (P2-04, Q6, Q7): the page behind the mailed
 * link, and accept or decline (also used by the dashboard banner). The routes sit behind
 * `auth` and `verified`. The id routes answer 404 to anyone but the invited address, so an
 * invitation id never reveals who was invited.
 */
class InvitationController extends Controller
{
    public function __construct(private readonly TeamService $teams) {}

    public function show(Request $request, string $token): View|RedirectResponse
    {
        $invitation = Invitation::findByPlainToken($token);

        abort_if($invitation === null, 404);

        try {
            $this->teams->assertUsableBy($invitation, $request->user());
        } catch (InvitationException $exception) {
            return redirect()->route('dashboard.index')->with('error', $exception->getMessage());
        }

        return view('invitations.show', ['invitation' => $invitation->load(['team', 'inviter'])]);
    }

    public function accept(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->abortUnlessInvited($request, $invitation);

        try {
            $team = $this->teams->acceptInvitation($invitation, $request->user());
        } catch (InvitationException $exception) {
            return redirect()->route('dashboard.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('teams.show', $team)->with('status', "You joined {$team->name}.");
    }

    public function decline(Request $request, Invitation $invitation): RedirectResponse
    {
        $this->abortUnlessInvited($request, $invitation);

        try {
            $this->teams->declineInvitation($invitation, $request->user());
        } catch (InvitationException $exception) {
            return redirect()->route('dashboard.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('dashboard.index')->with('status', 'Invitation declined.');
    }

    private function abortUnlessInvited(Request $request, Invitation $invitation): void
    {
        abort_unless(Str::lower($request->user()->email) === Str::lower($invitation->email), 404);
    }
}
