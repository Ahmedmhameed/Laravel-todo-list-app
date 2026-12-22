<?php

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * G35: one avatar per user on the public disk, initials without one, changed only by its owner
 * and seen by team mates wherever they already see that person.
 */
beforeEach(fn () => Storage::fake('public'));

function uploadAvatar(User $user, UploadedFile $file)
{
    return test()->actingAs($user)->from(route('dashboard.settings'))->post(route('dashboard.avatar.store'), ['avatar' => $file]);
}

/**
 * A team of two, a project and a task of the team assigned to and watched by the second.
 *
 * @return array{owner: User, mate: User, team: Team, project: Project, task: Task}
 */
function avatarWorld(): array
{
    [$team, $owner] = teamWithMember('owner');
    [, $mate] = teamWithMember('member', $team, User::factory()->create(['name' => 'Mona Member']));
    $project = Project::factory()->create(['team_id' => $team->id]);
    projectWithMember('member', $project, $mate);
    $task = Task::factory()->create(['project_id' => $project->id, 'user_id' => $owner->id, 'parent_task_id' => null, 'status' => 'backlog']);
    $task->assignees()->attach($mate->id, ['assigned_by' => $owner->id, 'assigned_at' => now()]);
    $task->addWatcher($mate);

    return compact('owner', 'mate', 'team', 'project', 'task');
}

it('makes initials from the first two words of the name', function (string $name, string $initials) {
    expect((new User(['name' => $name]))->initials())->toBe($initials);
})->with([['Mona Member', 'MM'], ['olivia', 'O'], ['Ada King Lovelace', 'AK'], ['  Émile   Zola ', 'ÉZ']]);

it('saves a valid image and shows it', function (string $name) {
    $user = User::factory()->create();

    uploadAvatar($user, UploadedFile::fake()->image($name, 200, 200))->assertSessionHasNoErrors()->assertRedirect(route('dashboard.settings'));

    $path = $user->fresh()->avatar_path;
    expect($path)->toStartWith('avatars/')->not->toContain('me.');
    Storage::disk('public')->assertExists($path);
    $this->get(route('dashboard.settings'))->assertSee(Storage::disk('public')->url($path), false);
})->with(['me.png', 'me.jpg', 'me.webp']);

it('refuses a file that is too large, the wrong type, or missing', function (Closure $file) {
    $user = User::factory()->create();

    uploadAvatar($user, $file())->assertSessionHasErrorsIn('avatar', 'avatar');

    expect($user->fresh()->avatar_path)->toBeNull()
        ->and(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'over 2 MB' => [fn () => UploadedFile::fake()->image('big.png')->size(2049)],
    'a PDF' => [fn () => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf')],
    'a GIF' => [fn () => UploadedFile::fake()->image('me.gif')],
    // Judged by its content, not by its name.
    'a PDF named .png' => [function () {
        $path = tempnam(sys_get_temp_dir(), 'avatar');
        file_put_contents($path, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");

        return new UploadedFile($path, 'me.png', 'image/png', null, true);
    }],
]);

it('accepts exactly 2 MB', function () {
    $user = User::factory()->create();

    uploadAvatar($user, UploadedFile::fake()->image('me.png')->size(2048))->assertSessionHasNoErrors();

    expect($user->fresh()->avatar_path)->not->toBeNull();
});

it('deletes the old file when the avatar is replaced', function () {
    $user = User::factory()->create();
    uploadAvatar($user, UploadedFile::fake()->image('one.png'));
    $first = $user->fresh()->avatar_path;

    uploadAvatar($user, UploadedFile::fake()->image('two.png'));
    $second = $user->fresh()->avatar_path;

    expect($second)->not->toBe($first)
        ->and(Storage::disk('public')->allFiles())->toBe([$second]);
});

it('keeps the old avatar when the new file is refused', function () {
    $user = User::factory()->create();
    uploadAvatar($user, UploadedFile::fake()->image('one.png'));
    $first = $user->fresh()->avatar_path;

    uploadAvatar($user, UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf'));

    expect($user->fresh()->avatar_path)->toBe($first);
    Storage::disk('public')->assertExists($first);
});

it('restores the initials when the avatar is removed', function () {
    $user = User::factory()->create(['name' => 'Mona Member']);
    uploadAvatar($user, UploadedFile::fake()->image('me.png'));

    $this->actingAs($user)->delete(route('dashboard.avatar.destroy'))->assertSessionHasNoErrors();

    expect($user->fresh()->avatar_path)->toBeNull()
        ->and(Storage::disk('public')->allFiles())->toBe([]);
    $this->get(route('dashboard.settings'))->assertSee('data-initials="MM"', false)->assertDontSee('/storage/avatars/', false);
});

it('changes only the signed-in user\'s avatar', function () {
    $owner = User::factory()->create();
    uploadAvatar($owner, UploadedFile::fake()->image('me.png'));
    $mine = $owner->fresh()->avatar_path;
    $other = User::factory()->create();

    $this->actingAs($other)->post(route('dashboard.avatar.store'), ['avatar' => UploadedFile::fake()->image('x.png'), 'user_id' => $owner->id, 'user' => $owner->id]);
    $this->actingAs($other)->delete(route('dashboard.avatar.destroy'), ['user_id' => $owner->id]);

    expect($owner->fresh()->avatar_path)->toBe($mine);
    Storage::disk('public')->assertExists($mine);
});

it('refuses a guest', function () {
    $this->post(route('dashboard.avatar.store'), ['avatar' => UploadedFile::fake()->image('me.png')])->assertRedirect(route('login'));
    $this->delete(route('dashboard.avatar.destroy'))->assertRedirect(route('login'));

    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('deletes the file with the account', function () {
    $user = User::factory()->create();
    uploadAvatar($user, UploadedFile::fake()->image('me.png'));

    app(UserService::class)->deleteAccount($user->fresh(), ['independent' => ['tasks' => 0, 'subtasks' => 0]]);

    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('shows a team mate\'s image, or their initials, on team and task screens', function (bool $hasImage) {
    ['owner' => $owner, 'mate' => $mate, 'team' => $team, 'project' => $project, 'task' => $task] = avatarWorld();

    if ($hasImage) {
        uploadAvatar($mate, UploadedFile::fake()->image('mona.png'));
    }

    $expected = $hasImage ? Storage::disk('public')->url($mate->fresh()->avatar_path) : 'data-initials="MM"';

    $pages = [
        'team cards' => route('teams.index'),
        'team page' => route('teams.show', $team),
        'projects' => route('projects.index'),
        'project page' => route('projects.show', $project),
        'task list' => route('tasks.index', ['view' => 'list']),
        'watchers' => route('tasks.watchers.index', $task),
    ];

    foreach ($pages as $page => $url) {
        $html = $this->actingAs($owner)->get($url)->assertOk()->getContent();

        expect(str_contains($html, $expected))->toBeTrue("{$page} does not show it");
    }
})->with([true, false]);

it('gives the task dialog the assignee\'s image and initials', function () {
    ['owner' => $owner, 'mate' => $mate, 'task' => $task] = avatarWorld();

    expect($task->dialogPayload($owner))->toMatchArray(['assignee_avatar_url' => null, 'assignee_initials' => 'MM']);

    uploadAvatar($mate, UploadedFile::fake()->image('mona.png'));

    expect($task->fresh()->dialogPayload($owner)['assignee_avatar_url'])->toBe(Storage::disk('public')->url($mate->fresh()->avatar_path));

    $this->actingAs($owner)->get(route('tasks.index'))->assertSee('data-dialog-assignee-avatar', false);
});

it('no longer points at a placeholder picture', function () {
    $user = User::factory()->create();

    foreach (['dashboard.index', 'dashboard.settings', 'tasks.index'] as $route) {
        $this->actingAs($user)->get(route($route))->assertDontSee('user.png', false);
    }
});
