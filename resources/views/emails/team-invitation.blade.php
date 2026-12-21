<p>Hello,</p>

<p>{{ $invitation->inviter?->name ?? 'A team owner' }} invited you to join <strong>{{ $invitation->team->name }}</strong> on Apex Task as {{ $invitation->role->value }}.</p>

<p><a href="{{ $acceptUrl }}">Accept the invitation</a></p>

<p>Log in or register with {{ $invitation->email }} first: the invitation only works for that address. The link expires on {{ $invitation->expires_at->format('M j, Y') }} and can be used once.</p>
