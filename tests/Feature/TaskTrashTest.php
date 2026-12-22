<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/**
 * P2-16 (Q20, Q27): the Trash page and task restore. Restoring a parent restores only the
 * subtasks the cascade deleted. A subtask deleted earlier stays deleted. Restoring is
 * refused when the project, or its team, is archived.
 */

/**
 * A parent with a live-then-cascaded subtask, a nested one, and a subtask deleted earlier.
 *
 * @return array{project: Project, owner: User, parent: Task, cascaded: Task, nested: Task, earlier: Task}
 */
function trashedFamily(): array
{
    [$project, $owner] = projectWithMember('owner');
    $parent = projectTask($project, $owner);
    $cascaded = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $parent->id, 'user_id' => $owner->id]);
    $nested = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $cascaded->id, 'user_id' => $owner->id]);
    $earlier = Task::factory()->create(['project_id' => $project->id, 'parent_task_id' => $parent->id, 'user_id' => $owner->id]);

    $earlier->delete();
    $parent->delete();

    return compact('project', 'owner', 'parent', 'cascaded', 'nested', 'earlier');
}

function isTrashed(Task $task): bool
{
    return Task::withTrashed()->find($task->id)->trashed();
}

describe('restore', function () {
    it('restores the parent and only the subtasks the cascade deleted', function () {
        ['owner' => $owner, 'parent' => $parent, 'cascaded' => $cascaded, 'nested' => $nested, 'earlier' => $earlier] = trashedFamily();

        $this->actingAs($owner)->post(route('tasks.restore', $parent))->assertRedirect(route('trash.index'))->assertSessionHas('status');

        expect(isTrashed($parent))->toBeFalse()
            ->and(isTrashed($cascaded))->toBeFalse()
            ->and(isTrashed($nested))->toBeFalse()
            ->and(isTrashed($earlier))->toBeTrue();
    });

    it('does not restore a subtask deleted earlier, even when it was deleted in the same second', function () {
        ['owner' => $owner, 'parent' => $parent, 'earlier' => $earlier] = trashedFamily();
        Task::withTrashed()->whereKey([$parent->id, $earlier->id])->update(['deleted_at' => now()->startOfSecond()]);

        $this->actingAs($owner)->post(route('tasks.restore', $parent))->assertRedirect();

        expect(isTrashed($earlier))->toBeTrue();
    });

    it('restores a subtask deleted earlier on its own, once the parent is back', function () {
        ['owner' => $owner, 'parent' => $parent, 'earlier' => $earlier] = trashedFamily();

        $this->actingAs($owner)->post(route('tasks.restore', $earlier))->assertForbidden();
        expect(isTrashed($earlier))->toBeTrue();

        $this->actingAs($owner)->post(route('tasks.restore', $parent))->assertRedirect();
        $this->actingAs($owner)->post(route('tasks.restore', $earlier))->assertRedirect();

        expect(isTrashed($earlier))->toBeFalse();
    });

    it('refuses to restore a cascaded subtask while its parent is in the trash', function () {
        ['owner' => $owner, 'cascaded' => $cascaded] = trashedFamily();

        $this->actingAs($owner)->post(route('tasks.restore', $cascaded))->assertForbidden();

        expect(isTrashed($cascaded))->toBeTrue();
        expect(Gate::forUser($owner)->inspect('restore', Task::withTrashed()->find($cascaded->id))->message())->toBe(DenialReason::ParentInTrash->message());
    });

    it('refuses to restore a task of an archived project and leaves it in the trash (Q27)', function (string $role) {
        [$project, $user] = projectWithMember($role, Project::factory()->archived()->create());
        $task = projectTask($project, $user);
        $task->delete();

        $this->actingAs($user)->post(route('tasks.restore', $task))->assertForbidden();

        expect(isTrashed($task))->toBeTrue();
        expect(Gate::forUser($user)->inspect('restore', Task::withTrashed()->find($task->id))->message())->toBe(DenialReason::ProjectArchived->message());
    })->with('roles');

    it('refuses to restore a task of a project whose team is archived (Q27)', function () {
        $team = Team::factory()->create(['archived_at' => now()]);
        [$project, $owner] = projectWithMember('owner', Project::factory()->create(['team_id' => $team->id]));
        $task = projectTask($project, $owner);
        $task->delete();

        $this->actingAs($owner)->post(route('tasks.restore', $task))->assertForbidden();

        expect(isTrashed($task))->toBeTrue()
            ->and(Gate::forUser($owner)->inspect('restore', Task::withTrashed()->find($task->id))->message())->toBe(DenialReason::ProjectTeamArchived->message());
    });

    it('does not restore the subtasks of a refused parent', function () {
        ['project' => $project, 'owner' => $owner, 'parent' => $parent, 'cascaded' => $cascaded] = trashedFamily();
        $project->forceFill(['archived_at' => now()])->save();

        $this->actingAs($owner)->post(route('tasks.restore', $parent))->assertForbidden();

        expect(isTrashed($parent))->toBeTrue()->and(isTrashed($cascaded))->toBeTrue();
    });

    it('follows the delete rules per role', function (string $role) {
        [$project, $user] = projectWithMember($role);
        $others = projectTask($project);
        $own = projectTask($project, $user);
        $others->delete();
        $own->delete();

        $ownResponse = $this->actingAs($user)->post(route('tasks.restore', $own));
        $othersResponse = $this->actingAs($user)->post(route('tasks.restore', $others));

        match ($role) {
            'owner', 'admin' => [$ownResponse->assertRedirect(), $othersResponse->assertRedirect()],
            'member' => [$ownResponse->assertRedirect(), $othersResponse->assertForbidden()],
            'viewer' => [$ownResponse->assertForbidden(), $othersResponse->assertForbidden()],
            default => throw new InvalidArgumentException($role),
        };

        expect(isTrashed($own))->toBe($role === 'viewer')
            ->and(isTrashed($others))->toBe(! in_array($role, ['owner', 'admin'], true));
    })->with('roles');

    it('lets the creator restore an independent task and nobody else', function () {
        $creator = User::factory()->create();
        $task = Task::factory()->personal()->create(['user_id' => $creator->id]);
        $task->delete();

        $this->actingAs(User::factory()->create())->post(route('tasks.restore', $task))->assertNotFound();
        expect(isTrashed($task))->toBeTrue();

        $this->actingAs($creator)->post(route('tasks.restore', $task))->assertRedirect();
        expect(isTrashed($task))->toBeFalse();
    });

    it('answers 404 to non-members', function () {
        $task = projectTask(Project::factory()->create());
        $task->delete();

        $this->actingAs(User::factory()->create())->post(route('tasks.restore', $task))->assertNotFound();

        expect(isTrashed($task))->toBeTrue();
    });

    it('refuses to restore a task that is not in the trash', function () {
        [$project, $owner] = projectWithMember('owner');
        $task = projectTask($project, $owner);

        $this->actingAs($owner)->post(route('tasks.restore', $task))->assertForbidden();
    });
});

describe('trash page', function () {
    it('lists the trashed tasks the user can see, newest first, and nothing else', function () {
        [$project, $member] = projectWithMember('member');
        $first = projectTask($project, $member);
        $second = projectTask($project, $member);
        $live = projectTask($project, $member);
        $foreign = projectTask(Project::factory()->create());
        $personal = Task::factory()->personal()->create(['user_id' => $member->id]);
        $first->delete();
        $personal->delete();
        $foreign->delete();
        $second->delete();
        Task::withTrashed()->whereKey($second->id)->update(['deleted_at' => now()->addMinute()]);

        $html = $this->actingAs($member)->get(route('trash.index'))->assertOk()->getContent();

        expect($html)->toContain($first->title)->toContain($second->title)->toContain($personal->title)
            ->not->toContain($live->title)->not->toContain($foreign->title)
            ->and(strpos($html, $second->title))->toBeLessThan(strpos($html, $first->title));
    });

    it('lists a parent once with the number of subtasks that come back with it, and an earlier one on its own', function () {
        ['owner' => $owner, 'parent' => $parent, 'cascaded' => $cascaded, 'nested' => $nested, 'earlier' => $earlier] = trashedFamily();

        $html = $this->actingAs($owner)->get(route('trash.index'))->assertOk()->getContent();

        expect(substr_count($html, 'data-trash-task="'.$parent->id.'"'))->toBe(1)
            ->and($html)->toContain('data-trash-task="'.$earlier->id.'"')
            ->and($html)->not->toContain('data-trash-task="'.$cascaded->id.'"')
            ->and($html)->not->toContain('data-trash-task="'.$nested->id.'"')
            ->and($html)->toContain('data-restores-subtasks="'.$parent->id.':2"')
            ->and(controlsIn($html, 'restore'))->toHaveCount(2);
    });

    it('shows a restore control per task that is disabled with the reason when it would be refused', function () {
        [$archivedProject, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
        $frozen = projectTask($archivedProject, $owner);
        [$project] = projectWithMember('viewer', null, $owner);
        $viewerTask = projectTask($project);
        $free = Task::factory()->personal()->create(['user_id' => $owner->id]);
        $frozen->delete();
        $viewerTask->delete();
        $free->delete();

        $html = $this->actingAs($owner)->get(route('trash.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'restore', "task:{$frozen->id}"), DenialReason::ProjectArchived);
        expectDisabledWith(controlFor($html, 'restore', "task:{$viewerTask->id}"), DenialReason::ViewerReadOnly);
        expectEnabled(controlFor($html, 'restore', "task:{$free->id}"));
    });

    it('shows a restore control disabled when the parent is still in the trash', function () {
        ['owner' => $owner, 'earlier' => $earlier, 'parent' => $parent] = trashedFamily();

        $html = $this->actingAs($owner)->get(route('trash.index'))->assertOk()->getContent();

        expectDisabledWith(controlFor($html, 'restore', "task:{$earlier->id}"), DenialReason::ParentInTrash);
        expectEnabled(controlFor($html, 'restore', "task:{$parent->id}"));
    });

    it('says so when the trash is empty and never shows another user\'s tasks', function () {
        projectTask(Project::factory()->create())->delete();
        Task::factory()->personal()->create()->delete();

        $html = $this->actingAs(User::factory()->create())->get(route('trash.index'))->assertOk()->getContent();

        expect($html)->toContain('Trash is empty')->and(controlsIn($html, 'restore'))->toBeEmpty();
    });

    it('is linked in the navigation and needs a verified login', function () {
        $this->actingAs(User::factory()->create())->get(route('tasks.index'))->assertSee(route('trash.index', [], false));

        auth()->logout();
        $this->get(route('trash.index'))->assertRedirect();
        $this->actingAs(User::factory()->unverified()->create())->get(route('trash.index'))->assertRedirect(route('verification.notice'));
    });
});

it('no longer has the static archive mockup page or a link to it (P2-16)', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard/archive')->assertNotFound();
    expect(Route::has('dashboard.archive'))->toBeFalse();

    $html = $this->actingAs($user)->get(route('trash.index'))->getContent();

    expect($html)->not->toContain('dashboard/archive')->toContain(route('trash.index', [], false));
});
