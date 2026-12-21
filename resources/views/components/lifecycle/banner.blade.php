{{--
Archived banner (P2-16, Q27)
============================
Shown on the page of an archived team or project. The reason is the same text the policies give
for a denied write, and the banner says who can restore it.
--}}
@props(['model'])

@php
    $isTeam = $model instanceof \App\Models\Team;
    $reason = match (true) {
        $isTeam => \App\Enums\DenialReason::TeamArchived,
        $model->isArchivedItself() => \App\Enums\DenialReason::ProjectArchived,
        default => \App\Enums\DenialReason::ProjectTeamArchived,
    };
    $who = $reason === \App\Enums\DenialReason::ProjectTeamArchived
        ? "Only the team's owners and admins can restore the team."
        : 'Only owners and admins can restore it.';
@endphp

@if ($model->isArchived())
    <div data-archived-banner="{{ $isTeam ? 'team' : 'project' }}" role="status"
        class="flex items-start gap-md rounded-xl border border-outline-variant/30 bg-surface-container-high px-lg py-md text-on-surface">
        <span class="material-symbols-outlined text-[24px] text-on-surface-variant">inventory_2</span>
        <div class="flex-1 space-y-0.5">
            <p class="font-label-md text-label-md">{{ $reason->message() }}</p>
            <p class="text-xs text-on-surface-variant">{{ $who }}</p>
        </div>
    </div>
@endif
