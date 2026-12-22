<?php

namespace App\Mail;

use App\Models\Invitation;
use App\Models\User;
use App\Services\Display;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * The invitation mail (P2-04). It carries the accept link with the raw token, which exists
 * only on the invitation instance that was just issued or resent (D5).
 */
class TeamInvitationMail extends Mailable
{
    public readonly string $acceptUrl;

    public function __construct(public readonly Invitation $invitation, string $plainToken)
    {
        $this->acceptUrl = route('invitations.show', $plainToken);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "You are invited to join {$this->invitation->team->name}");
    }

    public function content(): Content
    {
        // The recipient's timezone when they already have an account, otherwise UTC (G29).
        $recipient = User::query()->whereRaw('lower(email) = ?', [mb_strtolower($this->invitation->email)])->first();

        return new Content(view: 'emails.team-invitation', with: [
            'timezone' => $recipient === null ? 'UTC' : Display::timezone($recipient),
        ]);
    }
}
