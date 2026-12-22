<?php

namespace App\Policies;

use App\Enums\DenialReason;
use App\Enums\MemberRole;
use App\Models\Event;
use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Calendar events (P2-13, G22). A personal event (no team, no project) belongs to its creator
 * alone. A team event follows the team role, and an event of a project follows the effective
 * project role (Q3). Nothing is written while the project or team is archived (Q27).
 */
class EventPolicy
{
    public function view(User $user, Event $event): bool
    {
        return $event->isPersonal()
            ? $event->created_by === $user->id
            : $this->roleFor($user, $event->team, $event->project) !== null;
    }

    /**
     * Without a team or project this asks about a personal event, which anyone may create.
     */
    public function create(User $user, ?Team $team = null, ?Project $project = null): Response
    {
        if ($team === null && $project === null) {
            return Response::allow();
        }

        if ($reason = $this->frozenReason($team, $project)) {
            return $reason->deny();
        }

        return match (true) {
            ($role = $this->roleFor($user, $team, $project)) === null => DenialReason::NotAMember->deny(),
            $role->atLeast(MemberRole::Member) => Response::allow(),
            default => DenialReason::ViewerReadOnly->deny(),
        };
    }

    public function update(User $user, Event $event): Response
    {
        return $this->change($user, $event);
    }

    public function delete(User $user, Event $event): Response
    {
        return $this->change($user, $event);
    }

    /**
     * An owner or admin, or the creator while they may still create it (G22, G23).
     */
    private function change(User $user, Event $event): Response
    {
        if ($event->isPersonal()) {
            return $event->created_by === $user->id ? Response::allow() : DenialReason::NotAMember->deny();
        }

        if ($reason = $this->frozenReason($event->team, $event->project)) {
            return $reason->deny();
        }

        return match (true) {
            ($role = $this->roleFor($user, $event->team, $event->project)) === null => DenialReason::NotAMember->deny(),
            $role->canManage() => Response::allow(),
            $event->created_by !== $user->id => DenialReason::EventCreatorOrManager->deny(),
            $role->atLeast(MemberRole::Member) => Response::allow(),
            default => DenialReason::ViewerReadOnly->deny(),
        };
    }

    private function roleFor(User $user, ?Team $team, ?Project $project): ?MemberRole
    {
        return $project !== null ? $project->roleFor($user) : $team?->roleFor($user);
    }

    private function frozenReason(?Team $team, ?Project $project): ?DenialReason
    {
        return match (true) {
            $project?->isArchivedItself() => DenialReason::ProjectArchived,
            $project?->team?->isArchived() => DenialReason::ProjectTeamArchived,
            $project === null && $team?->isArchived() => DenialReason::TeamArchived,
            default => null,
        };
    }
}
