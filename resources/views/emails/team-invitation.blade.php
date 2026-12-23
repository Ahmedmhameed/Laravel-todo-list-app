<p>Hello,</p>

<p>{{ $invitation->inviter?->name ?? 'A team owner' }} invited you to join <strong>{{ $invitation->team->name }}</strong> on Apex Task as {{ $invitation->role->value }}.</p>

<p><a href="{{ $acceptUrl }}">Accept the invitation</a></p>

<p>Log in or register with {{ $invitation->email }} first: the invitation only works for that address. The link expires on {{ \App\Services\Display::date(\App\Services\Display::local($invitation->expires_at, $timezone)) }} and can be used once.</p>
