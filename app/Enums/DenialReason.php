<?php

namespace App\Enums;

use Illuminate\Auth\Access\Response;

/**
 * Why a policy said no (Q26). The policies return these as their denial message and the
 * UI shows that message next to the disabled control, so the wording lives only here.
 */
enum DenialReason: string
{
    case NotAMember = 'not-a-member';
    case NeedsManager = 'needs-manager';
    case ViewerReadOnly = 'viewer-read-only';
    case OwnerOnly = 'owner-only';
    case CreatorOnly = 'creator-only';
    case MemberOwnTasksOnly = 'member-own-tasks-only';
    case TeamArchived = 'team-archived';
    case ProjectArchived = 'project-archived';
    case ProjectTeamArchived = 'project-team-archived';
    case ArchiveFirst = 'archive-first';
    case NotArchived = 'not-archived';
    case NoTeam = 'no-team';
    case ParentInTrash = 'parent-in-trash';
    case NotInTrash = 'not-in-trash';

    public function message(): string
    {
        return match ($this) {
            self::NotAMember => 'You are not a member here.',
            self::NeedsManager => 'Only owners and admins can do this.',
            self::ViewerReadOnly => 'Viewers have read-only access. Ask an owner or admin for the Member role.',
            self::OwnerOnly => 'Only the team owner can do this.',
            self::CreatorOnly => 'Only the person who created this task can do this.',
            self::MemberOwnTasksOnly => 'Members can only delete or restore tasks they created.',
            self::TeamArchived => 'This team is archived and read-only. Restore it to make changes.',
            self::ProjectArchived => 'This project is archived and read-only. Restore it to make changes.',
            self::ProjectTeamArchived => 'The team of this project is archived, so the project is read-only. Restore the team first.',
            self::ArchiveFirst => 'Archive it first. Use the Archive button, then it can be permanently deleted.',
            self::NotArchived => 'It is not archived.',
            self::NoTeam => 'You need to belong to a team first.',
            self::ParentInTrash => 'Restore the parent task first.',
            self::NotInTrash => 'It is not in the trash.',
        };
    }

    public function deny(): Response
    {
        return Response::deny($this->message());
    }
}
