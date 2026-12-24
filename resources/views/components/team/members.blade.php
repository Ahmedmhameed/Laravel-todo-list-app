{{--
Team members (P2-03, Q5, Q18, Q22, Q29)
=======================================
The members of a team with their roles and the actions on them: change role, remove, make owner,
and leave. Every action is an ability button, so a person without the right sees it disabled with
the reason (Q26). Adding people is not here: it goes through invitations (P2-04).
--}}
@props(['team'])

@php
    use App\Enums\MemberRole;

    $me = auth()->user();
    $rank = ['owner' => 0, 'admin' => 1, 'member' => 2, 'viewer' => 3];

    $rows = $team->members->map(fn ($user) => [
        'user' => $user,
        'role' => $team->owner_id === $user->id ? 'owner' : $user->pivot->role,
    ]);

    if (! $rows->contains(fn ($row) => $row['user']->id === $team->owner_id) && $team->owner) {
        $rows->push(['user' => $team->owner, 'role' => 'owner']);
    }

    $rows = $rows->sortBy(fn ($row) => [$rank[$row['role']] ?? 9, mb_strtolower($row['user']->name)])->values();
    $isOwner = $team->roleFor($me) === MemberRole::Owner;

    // A refused "Make owner" is shown beside the form that was sent, not at the top of the list.
    $transferError = old('user_id') === null ? '' : ($errors->first('current_password') ?: $errors->first('user_id'));
    $transferTo = $transferError === '' ? null : (int) old('user_id');
    $listed = $rows->contains(fn ($row) => $row['user']->id === $transferTo && $transferTo !== $me->id);
@endphp

<section class="px-gutter py-md" aria-labelledby="team-members-title-{{ $team->id }}" data-team-members="{{ $team->id }}">
    <div class="flex items-center justify-between gap-md mb-md">
        <h3 id="team-members-title-{{ $team->id }}" class="font-headline-sm text-headline-sm text-on-surface">
            Members <span class="text-on-surface-variant font-normal">({{ $rows->count() }})</span>
        </h3>
        <form method="POST" action="{{ route('teams.leave', $team) }}">
            @csrf
            <x-ability-button ability="leave" :model="$team" type="submit" icon="logout" variant="secondary"
                onclick="return confirm('Leave this team? You lose access to its projects.')">Leave team</x-ability-button>
        </form>
    </div>

    @if ($errors->any() && ! $listed)
        <p role="alert" class="mb-md rounded-lg bg-error/10 px-md py-sm text-sm text-error">{{ $errors->first() }}</p>
    @endif

    <ul class="divide-y divide-outline-variant/20 rounded-xl border border-outline-variant/20 bg-surface-container-low">
        @foreach ($rows as $row)
            @php
                $member = $row['user'];
                $key = 'member:'.$member->id;
                $isMe = $member->id === $me->id;
            @endphp
            <li class="flex flex-col gap-md p-md md:flex-row md:items-start md:justify-between" data-member-row="{{ $member->id }}"
                data-member-role="{{ $row['role'] }}">
                <div class="flex items-center gap-md min-w-0">
                    <x-user-avatar :user="$member" />
                    <div class="min-w-0">
                        <p class="font-label-md text-label-md text-on-surface truncate">{{ $member->name }}@if ($isMe) <span class="text-on-surface-variant">(you)</span>@endif</p>
                        <p class="text-xs text-on-surface-variant truncate">{{ $member->email }}</p>
                    </div>
                    <x-ui.badge color="{{ $row['role'] === 'owner' ? 'primary' : 'surface' }}">{{ ucfirst($row['role']) }}</x-ui.badge>
                </div>

                <div class="flex flex-wrap items-start gap-sm">
                    <form method="POST" action="{{ route('teams.members.update', [$team, $member->id]) }}" class="flex items-start gap-xs">
                        @csrf
                        @method('PATCH')
                        <select name="role" aria-label="Role of {{ $member->name }}" @disabled($row['role'] === 'owner')
                            class="h-9 rounded-lg border border-outline/20 bg-surface-container px-2 text-xs text-on-surface">
                            @if ($row['role'] === 'owner')
                                <option value="owner" selected>Owner</option>
                            @endif
                            <option value="admin" @disabled(! $isOwner) @selected($row['role'] === 'admin')>Admin</option>
                            <option value="member" @selected($row['role'] === 'member')>Member</option>
                            <option value="viewer" @selected($row['role'] === 'viewer')>Viewer</option>
                        </select>
                        <x-ability-button ability="changeRole" :model="$team" :arguments="[$member]" :targetOverride="$key" type="submit"
                            icon="manage_accounts" variant="secondary">Change role</x-ability-button>
                    </form>

                    <form method="POST" action="{{ route('teams.members.destroy', [$team, $member->id]) }}">
                        @csrf
                        @method('DELETE')
                        <x-ability-button ability="removeMember" :model="$team" :arguments="[$member]" :targetOverride="$key" type="submit"
                            icon="person_remove" variant="danger-ghost"
                            onclick="return confirm({{ \Illuminate\Support\Js::from('Remove '.$member->name.' from the team? Their project memberships and assignments in this team are cancelled. Their tasks stay.') }})">Remove</x-ability-button>
                    </form>

                    @unless ($isMe)
                        @php $refused = $transferTo === $member->id; @endphp
                        <form method="POST" action="{{ route('teams.transfer', $team) }}">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $member->id }}" />
                            @can('transferOwnership', [$team, $member])
                                <input type="password" name="current_password" required autocomplete="current-password" data-transfer-password
                                    placeholder="Your password" aria-label="Your password, to make {{ $member->name }} the owner"
                                    @if ($refused) autofocus aria-invalid="true" aria-describedby="transfer-error-{{ $team->id }}-{{ $member->id }}" @endif
                                    class="h-9 rounded-lg border border-outline/20 bg-surface-container px-2 text-xs text-on-surface" />
                            @endcan
                            <x-ability-button ability="transferOwnership" :model="$team" :arguments="[$member]" :targetOverride="$key" type="submit"
                                icon="key" variant="ghost"
                                onclick="return confirm({{ \Illuminate\Support\Js::from('Make '.$member->name.' the owner? You become an admin.') }})">Make owner</x-ability-button>
                            @if ($refused)
                                <p id="transfer-error-{{ $team->id }}-{{ $member->id }}" role="alert" data-transfer-error
                                    class="mt-1 text-xs text-error">{{ $transferError }}</p>
                            @endif
                        </form>
                    @endunless
                </div>
            </li>
        @endforeach
    </ul>
</section>
