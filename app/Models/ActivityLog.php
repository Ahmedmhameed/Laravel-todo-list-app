<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Database\Factories\ActivityLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int|null $user_id null once the author's account is deleted
 */
class ActivityLog extends Model
{
    /** @use HasFactory<ActivityLogFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'team_id',
        'project_id',
        'task_id',
        'action',
        'description',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    /**
     * Who did it, or "deleted user" once the account is gone (G9).
     */
    public function actorName(): string
    {
        return $this->user->name ?? 'deleted user';
    }

    /**
     * The action in plain words, without the actor, for example "moved Design login to Completed".
     * Built from the stored properties, so it survives renames and deletions.
     */
    public function sentence(): string
    {
        $p = $this->properties ?? [];
        $title = $p['title'] ?? 'a task';
        $name = $p['name'] ?? '';
        $status = fn (?string $value): string => $value === null ? '' : (TaskStatus::tryFrom($value)?->label() ?? $value);

        return match ($this->action) {
            'task.created' => "created {$title}",
            'task.updated' => "edited {$title}".(isset($p['fields']) ? ' ('.implode(', ', $p['fields']).')' : ''),
            'task.deleted' => "deleted {$title}",
            'task.restored' => "restored {$title}",
            'task.status_changed' => "moved {$title} to ".$status($p['to'] ?? null),
            'task.assigned' => "assigned {$p['assignee']} to {$title}",
            'task.unassigned' => "removed {$p['assignee']} from {$title}",
            'comment.created' => "commented on {$title}",
            'project.created' => "created project {$name}",
            'project.updated' => "edited project {$name}",
            'project.deleted' => "deleted project {$name}",
            'project.archived' => "archived project {$name}",
            'project.restored' => "restored project {$name}",
            'team.created' => "created team {$name}",
            'team.updated' => "edited team {$name}",
            'team.deleted' => "deleted team {$name}",
            'team.archived' => "archived team {$name}",
            'team.restored' => "restored team {$name}",
            'member.added' => "added {$p['member']} to {$name} as ".($p['role'] ?? 'member'),
            'member.removed' => "removed {$p['member']} from {$name}",
            'member.left' => "left {$name}",
            'member.role_changed' => isset($p['override_removed'])
                ? "put {$p['member']} back on the team role in {$name}"
                : "changed the role of {$p['member']} to ".($p['role'] ?? '')." in {$name}",
            'ownership.transferred' => "transferred ownership of {$name} to {$p['to']}",
            'invitation.sent' => "invited {$p['email']} to {$name}",
            'invitation.resent' => "resent the invitation to {$p['email']} for {$name}",
            'invitation.revoked' => "revoked the invitation of {$p['email']} to {$name}",
            'invitation.accepted' => "accepted the invitation to {$name}",
            'invitation.declined' => "declined the invitation to {$name}",
            default => $this->description ?? str_replace('.', ' ', $this->action),
        };
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Team, $this>
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
