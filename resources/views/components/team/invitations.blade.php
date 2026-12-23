@props(['team'])
{{--
Invitations on the team page (P2-04, Q6, Q22, Q28). The invite form is always shown: the
submit button is an ability button, so someone who may not invite sees why. The admin role is
only offered to the owner.
--}}
@php
    $me = auth()->user();
    $isOwner = $team->roleFor($me) === \App\Enums\MemberRole::Owner;
    $canSee = $team->roleFor($me)?->canManage() ?? false;
    $invitations = $canSee ? $team->invitations()->with('inviter')->latest()->limit(50)->get() : collect();
@endphp

<section class="px-gutter py-md" aria-labelledby="team-invitations-title-{{ $team->id }}" data-team-invitations="{{ $team->id }}">
    <h3 id="team-invitations-title-{{ $team->id }}" class="font-headline-sm text-headline-sm text-on-surface mb-md">Invite someone</h3>

    @if ($errors->has('email') || $errors->has('role'))
        <p role="alert" class="mb-md rounded-lg bg-error/10 px-md py-sm text-sm text-error">{{ $errors->first('email') ?: $errors->first('role') }}</p>
    @endif

    <form method="POST" action="{{ route('teams.invitations.store', $team) }}" class="flex flex-wrap items-start gap-sm" data-invite-form>
        @csrf
        <input type="email" name="email" required placeholder="name@example.com" aria-label="Email to invite" value="{{ old('email') }}"
            class="h-9 w-64 rounded-lg border border-outline/20 bg-surface-container px-2 text-sm text-on-surface" />
        <select name="role" aria-label="Role" class="h-9 rounded-lg border border-outline/20 bg-surface-container px-2 text-sm text-on-surface">
            <option value="member" data-invite-role="member">Member</option>
            <option value="viewer" data-invite-role="viewer">Viewer</option>
            @if ($isOwner)
                <option value="admin" data-invite-role="admin">Admin</option>
            @endif
        </select>
        <x-ability-button ability="invite" :model="$team" type="submit" icon="mail" variant="secondary">Send invitation</x-ability-button>
    </form>

    @if ($canSee && $invitations->isNotEmpty())
        <h3 class="font-headline-sm text-headline-sm text-on-surface mt-lg mb-md">Invitations</h3>
        <ul class="divide-y divide-outline-variant/20 rounded-xl border border-outline-variant/20 bg-surface-container-low">
            @foreach ($invitations as $invitation)
                @php $status = $invitation->status(); @endphp
                <li class="flex flex-wrap items-center justify-between gap-md p-md" data-invitation-row="{{ $invitation->id }}" data-invitation-status="{{ $status }}">
                    <div class="min-w-0">
                        <p class="truncate text-on-surface">{{ $invitation->email }}</p>
                        <p class="text-xs text-on-surface-variant">
                            {{ ucfirst($invitation->role->value) }}
                            @if ($status === 'pending' || $status === 'expired')
                                &middot; {{ $status === 'expired' ? 'expired' : 'expires' }} {{ \App\Services\Display::date(\App\Services\Display::local($invitation->expires_at)) }}
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-sm">
                        <x-ui.badge color="{{ $status === 'pending' ? 'primary' : 'surface' }}">{{ ucfirst($status) }}</x-ui.badge>
                        @unless ($invitation->isClosed())
                            <form method="POST" action="{{ route('teams.invitations.resend', [$team, $invitation]) }}">
                                @csrf
                                <x-ability-button ability="resendInvitation" :model="$team" :arguments="[$invitation]" :targetOverride="'invitation:'.$invitation->id"
                                    type="submit" icon="forward_to_inbox" variant="secondary">Resend</x-ability-button>
                            </form>
                            <form method="POST" action="{{ route('teams.invitations.revoke', [$team, $invitation]) }}">
                                @csrf
                                @method('DELETE')
                                <x-ability-button ability="revokeInvitation" :model="$team" :arguments="[$invitation]" :targetOverride="'invitation:'.$invitation->id"
                                    type="submit" icon="block" variant="secondary">Revoke</x-ability-button>
                            </form>
                        @endunless
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
