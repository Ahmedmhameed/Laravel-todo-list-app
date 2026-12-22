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
    case OwnerOnlyDeletes = 'owner-only-deletes';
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
    case OwnerMustTransfer = 'owner-must-transfer';
    case CannotActOnSelf = 'cannot-act-on-self';
    case AdminsManagedByOwner = 'admins-managed-by-owner';
    case OwnerIsProtected = 'owner-is-protected';
    case OnlyOwnerMakesAdmins = 'only-owner-makes-admins';
    case OwnerRoleByTransfer = 'owner-role-by-transfer';
    case TransferToSelf = 'transfer-to-self';
    case TransferNeedsMember = 'transfer-needs-member';
    case TargetNotMember = 'target-not-member';
    case OwnProjectRole = 'own-project-role';
    case ProjectOwnerKeepsRole = 'project-owner-keeps-role';
    case OnlyProjectOwnerSetsAdmins = 'only-project-owner-sets-admins';
    case NotTeamMember = 'not-team-member';
    case SubtaskDepthLimit = 'subtask-depth-limit';
    case CommentAuthorOnly = 'comment-author-only';
    case CommentAuthorOrManager = 'comment-author-or-manager';
    case EventCreatorOrManager = 'event-creator-or-manager';

    public function message(): string
    {
        return match ($this) {
            self::NotAMember => 'You are not a member here.',
            self::NeedsManager => 'Only owners and admins can do this.',
            self::ViewerReadOnly => 'Viewers have read-only access. Ask an owner or admin for the Member role.',
            self::OwnerOnly => 'Only the team owner can do this.',
            self::OwnerOnlyDeletes => 'Only the owner can delete.',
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
            self::OwnerMustTransfer => 'The owner cannot leave. Transfer ownership first.',
            self::CannotActOnSelf => 'You cannot do this to yourself. Leave the team instead, or transfer ownership if you are the owner.',
            self::AdminsManagedByOwner => 'Only the owner can change or remove admins.',
            self::OwnerIsProtected => 'The owner can only be changed by transferring ownership.',
            self::OnlyOwnerMakesAdmins => 'Only the owner can make someone an admin.',
            self::OwnerRoleByTransfer => 'The owner role is only handed over by transferring ownership.',
            self::TransferToSelf => 'Ownership must go to someone else.',
            self::TransferNeedsMember => 'Ownership can only go to an existing member of the team.',
            self::TargetNotMember => 'That person is not a member of this team.',
            self::OwnProjectRole => 'You cannot change your own project role.',
            self::ProjectOwnerKeepsRole => 'The project owner keeps the owner role.',
            self::OnlyProjectOwnerSetsAdmins => 'Only the project owner can set or change project admins.',
            self::SubtaskDepthLimit => 'Subtasks go three levels deep at most: task, subtask, sub-subtask.',
            self::CommentAuthorOnly => 'Only the author can edit this comment.',
            self::CommentAuthorOrManager => 'Only the author, or an owner or admin of the project, can delete this comment.',
            self::EventCreatorOrManager => 'Only the person who created this event, or an owner or admin, can change it.',
            self::NotTeamMember => 'Only members of the team can be project members. Invite them to the team first.',
        };
    }

    public function deny(): Response
    {
        return Response::deny($this->message());
    }
}
