<?php

use App\Enums\DenialReason;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

/**
 * P2-05 (Q10, Q1, G13, G9): task comments on the details dialog.
 */

/**
 * A team with one person per role, a project and a task of it.
 *
 * @return array{team: Team, project: Project, task: Task, owner: User, admin: User, member: User, viewer: User}
 */
function commentWorld(): array
{
    $team = Team::factory()->create();
    $owner = $team->owner;
    [, $admin] = teamWithMember('admin', $team);
    [, $member] = teamWithMember('member', $team);
    [, $viewer] = teamWithMember('viewer', $team);
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $owner->id]);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $member->id, 'parent_task_id' => null]);

    return compact('team', 'project', 'task', 'owner', 'admin', 'member', 'viewer');
}

function postComment(User $user, Task $task, string $text = 'A comment', ?int $parent = null)
{
    return test()->actingAs($user)->post(route('tasks.comments.store', $task), array_filter(['comment' => $text, 'parent_id' => $parent], fn ($v) => $v !== null));
}

function commentBy(User $user, Task $task, array $state = []): TaskComment
{
    return TaskComment::factory()->create(['task_id' => $task->id, 'user_id' => $user->id, ...$state]);
}

describe('posting', function () {
    it('lets every role post, viewers included (Q10, G13)', function (string $role) {
        $w = commentWorld();

        postComment($w[$role], $w['task'], 'Hello team')->assertSessionHasNoErrors()->assertRedirect();

        $comment = TaskComment::firstOrFail();
        expect($comment->comment)->toBe('Hello team')->and($comment->user_id)->toBe($w[$role]->id)
            ->and($comment->task_id)->toBe($w['task']->id)->and($comment->parent_id)->toBeNull()->and($comment->edited_at)->toBeNull();
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('validates the text', function () {
        $w = commentWorld();

        postComment($w['member'], $w['task'], '')->assertSessionHasErrors('comment');
        postComment($w['member'], $w['task'], str_repeat('x', 5001))->assertSessionHasErrors('comment');

        expect(TaskComment::count())->toBe(0);
    });

    it('lets an assignee who is only a viewer comment', function () {
        $w = commentWorld();
        $w['task']->assignees()->attach($w['viewer']->id, ['assigned_by' => $w['owner']->id]);

        postComment($w['viewer'], $w['task'])->assertSessionHasNoErrors();

        expect(TaskComment::count())->toBe(1);
    });
});

describe('editing', function () {
    it('lets the author edit their own comment and marks it edited', function (string $role) {
        $w = commentWorld();
        $comment = commentBy($w[$role], $w['task']);

        $this->actingAs($w[$role])->patch(route('tasks.comments.update', [$w['task'], $comment]), ['comment' => 'Changed'])
            ->assertSessionHasNoErrors()->assertRedirect();

        expect($comment->fresh()->comment)->toBe('Changed')->and($comment->fresh()->edited_at)->not->toBeNull();
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('never lets anyone edit someone else\'s comment, not even the owner', function (string $editor) {
        $w = commentWorld();
        $comment = commentBy($w['member'], $w['task'], ['comment' => 'Original']);
        $other = $editor === 'member' ? User::factory()->create() : $w[$editor];
        if ($editor === 'member') {
            teamWithMember('member', $w['team'], $other);
        }

        $this->actingAs($other)->patch(route('tasks.comments.update', [$w['task'], $comment]), ['comment' => 'Hacked'])->assertForbidden();

        expect($comment->fresh()->comment)->toBe('Original')->and($comment->fresh()->edited_at)->toBeNull();
    })->with(['owner', 'admin', 'viewer', 'member']);
});

describe('deleting', function () {
    it('lets the author delete their own comment', function (string $role) {
        $w = commentWorld();
        $comment = commentBy($w[$role], $w['task']);

        $this->actingAs($w[$role])->delete(route('tasks.comments.destroy', [$w['task'], $comment]))->assertSessionHasNoErrors()->assertRedirect();

        expect(TaskComment::count())->toBe(0);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('lets owner and admin delete any comment on a project task, and nobody else', function (string $deleter, bool $allowed) {
        $w = commentWorld();
        $other = User::factory()->create();
        teamWithMember('member', $w['team'], $other);
        $comment = commentBy($other, $w['task']);

        $response = $this->actingAs($w[$deleter])->delete(route('tasks.comments.destroy', [$w['task'], $comment]));

        $allowed ? $response->assertRedirect() : $response->assertForbidden();
        expect(TaskComment::count())->toBe($allowed ? 0 : 1);
    })->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

    it('takes the replies with it', function () {
        $w = commentWorld();
        $parent = commentBy($w['member'], $w['task']);
        commentBy($w['viewer'], $w['task'], ['parent_id' => $parent->id]);

        $this->actingAs($w['member'])->delete(route('tasks.comments.destroy', [$w['task'], $parent]));

        expect(TaskComment::count())->toBe(0);
    });

    it('lets a deleting reply stay a reply-only change', function () {
        $w = commentWorld();
        $parent = commentBy($w['member'], $w['task']);
        $reply = commentBy($w['viewer'], $w['task'], ['parent_id' => $parent->id]);

        $this->actingAs($w['viewer'])->delete(route('tasks.comments.destroy', [$w['task'], $reply]));

        expect(TaskComment::pluck('id')->all())->toBe([$parent->id]);
    });
});

describe('replies', function () {
    it('are comments under a top-level comment of the same task, by any role', function (string $role) {
        $w = commentWorld();
        $parent = commentBy($w['member'], $w['task']);

        postComment($w[$role], $w['task'], 'Reply', $parent->id)->assertSessionHasNoErrors();

        $reply = TaskComment::where('parent_id', $parent->id)->firstOrFail();
        expect($reply->task_id)->toBe($w['task']->id)->and($reply->user_id)->toBe($w[$role]->id)
            ->and($parent->replies()->count())->toBe(1);
    })->with(['owner', 'admin', 'member', 'viewer']);

    it('refuse a reply to a reply (one level deep)', function () {
        $w = commentWorld();
        $parent = commentBy($w['member'], $w['task']);
        $reply = commentBy($w['viewer'], $w['task'], ['parent_id' => $parent->id]);

        postComment($w['member'], $w['task'], 'Nested', $reply->id)->assertSessionHasErrors(['parent_id' => 'Replies go under a comment, not under another reply.']);

        expect(TaskComment::count())->toBe(2);
    });

    it('refuse a parent from another task or one that does not exist', function () {
        $w = commentWorld();
        $foreign = commentBy($w['member'], Task::factory()->create(['project_id' => $w['project']->id]));

        postComment($w['member'], $w['task'], 'x', $foreign->id)->assertSessionHasErrors('parent_id');
        postComment($w['member'], $w['task'], 'x', 999999)->assertSessionHasErrors('parent_id');

        expect(TaskComment::count())->toBe(1);
    });
});

describe('archived projects and teams (Q27)', function () {
    it('refuse post, edit, delete and reply', function (string $what, string $role) {
        $w = commentWorld();
        $mine = commentBy($w[$role], $w['task']);
        $other = commentBy($w['member'], $w['task']);
        $what === 'project' ? $w['project']->forceFill(['archived_at' => now()])->save() : $w['team']->forceFill(['archived_at' => now()])->save();

        postComment($w[$role], $w['task'])->assertForbidden();
        postComment($w[$role], $w['task'], 'Reply', $other->id)->assertForbidden();
        $this->actingAs($w[$role])->patch(route('tasks.comments.update', [$w['task'], $mine]), ['comment' => 'Edited'])->assertForbidden();
        $this->actingAs($w[$role])->delete(route('tasks.comments.destroy', [$w['task'], $mine]))->assertForbidden();

        expect(TaskComment::count())->toBe(2)->and($mine->fresh()->comment)->toBe($mine->comment);
    })->with(['project', 'team'])->with(['owner', 'admin', 'member', 'viewer']);

    it('still lets everyone read them', function () {
        $w = commentWorld();
        commentBy($w['member'], $w['task'], ['comment' => 'Old news']);
        $w['project']->forceFill(['archived_at' => now()])->save();

        $this->actingAs($w['viewer'])->get(route('tasks.comments.index', $w['task']))->assertOk()->assertSee('Old news');
    });

    it('gives the archive reason through the policy', function () {
        $w = commentWorld();
        $w['project']->forceFill(['archived_at' => now()])->save();
        $comment = commentBy($w['member'], $w['task']);

        expect(Gate::forUser($w['member'])->inspect('comment', $w['task'])->message())->toBe(DenialReason::ProjectArchived->message())
            ->and(Gate::forUser($w['member'])->inspect('update', $comment)->message())->toBe(DenialReason::ProjectArchived->message())
            ->and(Gate::forUser($w['owner'])->inspect('delete', $comment)->message())->toBe(DenialReason::ProjectArchived->message());
    });
});

describe('independent tasks', function () {
    it('take comments from the creator and assignees, everyone else gets 404', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $stranger = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);

        postComment($creator, $task, 'By creator')->assertSessionHasNoErrors();
        postComment($assignee, $task, 'By assignee')->assertSessionHasNoErrors();
        postComment($stranger, $task)->assertNotFound();
        test()->actingAs($stranger)->get(route('tasks.comments.index', $task))->assertNotFound();

        expect(TaskComment::count())->toBe(2);
    });

    it('lets the assignee edit their own and refuses editing the creator\'s, while the creator may delete any', function () {
        $creator = User::factory()->create();
        $assignee = User::factory()->create();
        $task = Task::factory()->create(['user_id' => $creator->id, 'project_id' => null, 'parent_task_id' => null]);
        $task->assignees()->attach($assignee->id, ['assigned_by' => $creator->id]);
        $theirs = commentBy($assignee, $task);
        $mine = commentBy($creator, $task);

        $this->actingAs($assignee)->patch(route('tasks.comments.update', [$task, $theirs]), ['comment' => 'ok'])->assertSessionHasNoErrors();
        $this->actingAs($assignee)->patch(route('tasks.comments.update', [$task, $mine]), ['comment' => 'no'])->assertForbidden();
        $this->actingAs($assignee)->delete(route('tasks.comments.destroy', [$task, $mine]))->assertForbidden();
        $this->actingAs($creator)->patch(route('tasks.comments.update', [$task, $theirs]), ['comment' => 'no'])->assertForbidden();
        $this->actingAs($creator)->delete(route('tasks.comments.destroy', [$task, $theirs]))->assertRedirect();

        expect(TaskComment::pluck('id')->all())->toBe([$mine->id]);
    });
});

describe('non-members', function () {
    it('get 404 on every comment route', function () {
        $w = commentWorld();
        $outsider = User::factory()->create();
        $comment = commentBy($w['member'], $w['task']);

        $this->actingAs($outsider)->get(route('tasks.comments.index', $w['task']))->assertNotFound();
        postComment($outsider, $w['task'])->assertNotFound();
        $this->actingAs($outsider)->patch(route('tasks.comments.update', [$w['task'], $comment]), ['comment' => 'x'])->assertNotFound();
        $this->actingAs($outsider)->delete(route('tasks.comments.destroy', [$w['task'], $comment]))->assertNotFound();

        expect($comment->fresh()->comment)->toBe($comment->comment);
    });

    it('get 404 when the comment belongs to another task', function () {
        $w = commentWorld();
        $elsewhere = commentBy($w['member'], Task::factory()->create(['project_id' => $w['project']->id]));

        $this->actingAs($w['owner'])->patch(route('tasks.comments.update', [$w['task'], $elsewhere]), ['comment' => 'x'])->assertNotFound();
        $this->actingAs($w['owner'])->delete(route('tasks.comments.destroy', [$w['task'], $elsewhere]))->assertNotFound();
    });

    it('redirect guests to login', function () {
        $w = commentWorld();

        $this->post(route('tasks.comments.store', $w['task']), ['comment' => 'x'])->assertRedirect(route('login'));
    });
});

describe('the comments panel', function () {
    it('lists comments with replies, the author and an edited mark with the time', function () {
        $w = commentWorld();
        // An apostrophe is escaped in the page, so the names are matched escaped.
        $w['member']->update(['name' => "Siobhan O'Conner"]);
        $parent = commentBy($w['member'], $w['task'], ['comment' => 'Top level']);
        commentBy($w['viewer'], $w['task'], ['comment' => 'A reply', 'parent_id' => $parent->id]);
        $edited = commentBy($w['admin'], $w['task'], ['comment' => 'Fixed text', 'edited_at' => now()->subHour()]);

        $html = $this->actingAs($w['owner'])->get(route('tasks.comments.index', $w['task']))->assertOk()->getContent();

        expect($html)->toContain('Top level')->toContain('A reply')->toContain(e($w['member']->name))->toContain(e($w['viewer']->name))
            ->and(preg_replace('/\s+/', ' ', $html))->toContain('edited '.$edited->edited_at->format('M j, Y H:i'))
            ->and(substr_count($html, 'edited '))->toBe(1);
    });

    it('shows a deleted author as "deleted user" and keeps the comment (G9)', function () {
        $w = commentWorld();
        $author = User::factory()->create();
        teamWithMember('member', $w['team'], $author);
        $comment = commentBy($author, $w['task'], ['comment' => 'Still here']);

        $author->delete();

        expect($comment->fresh()->user_id)->toBeNull()->and($comment->fresh()->authorName())->toBe('deleted user');
        $this->actingAs($w['viewer'])->get(route('tasks.comments.index', $w['task']))->assertOk()->assertSee('Still here')->assertSee('deleted user');
    });

    it('has ability buttons: post for everyone who may, edit and delete with the reason where denied', function () {
        $w = commentWorld();
        $theirs = commentBy($w['member'], $w['task']);
        $mine = commentBy($w['viewer'], $w['task']);

        $html = $this->actingAs($w['viewer'])->get(route('tasks.comments.index', $w['task']))->getContent();

        expectEnabled(controlFor($html, 'comment', 'task:'.$w['task']->id));
        expectEnabled(controlFor($html, 'update', 'taskcomment:'.$mine->id));
        expectEnabled(controlFor($html, 'delete', 'taskcomment:'.$mine->id));
        expectDisabledWith(controlFor($html, 'update', 'taskcomment:'.$theirs->id), DenialReason::CommentAuthorOnly);
        expectDisabledWith(controlFor($html, 'delete', 'taskcomment:'.$theirs->id), DenialReason::CommentAuthorOrManager);
        expectEnabled(controlFor($html, 'comment', 'comment:'.$theirs->id));
    });

    it('lets owner and admin see delete enabled on everyone\'s comment', function (string $role) {
        $w = commentWorld();
        $theirs = commentBy($w['member'], $w['task']);

        $html = $this->actingAs($w[$role])->get(route('tasks.comments.index', $w['task']))->getContent();

        expectEnabled(controlFor($html, 'delete', 'taskcomment:'.$theirs->id));
        expectDisabledWith(controlFor($html, 'update', 'taskcomment:'.$theirs->id), DenialReason::CommentAuthorOnly);
    })->with(['owner', 'admin']);

    it('offers no reply button under a reply', function () {
        $w = commentWorld();
        $parent = commentBy($w['member'], $w['task']);
        $reply = commentBy($w['viewer'], $w['task'], ['parent_id' => $parent->id]);

        $html = $this->actingAs($w['owner'])->get(route('tasks.comments.index', $w['task']))->getContent();

        expect(collect(controlsIn($html, 'comment'))->pluck('target')->all())->toContain('comment:'.$parent->id)->not->toContain('comment:'.$reply->id);
    });

    it('is loaded into the details dialog of the tasks page and the project page', function () {
        $w = commentWorld();

        $tasks = $this->actingAs($w['member'])->get(route('tasks.index'))->assertOk()->getContent();
        $project = $this->actingAs($w['member'])->get(route('projects.show', $w['project']))->assertOk()->getContent();

        foreach ([$tasks, $project] as $html) {
            expect($html)->toContain('data-task-comments')->toContain(url('tasks'));
        }
    });
});
