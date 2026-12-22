<?php

use App\Models\Project;
use Illuminate\Support\Facades\Process;

/**
 * A2: archive a project, then delete it through the dialog, with the current password.
 */

/**
 * The inline script of the counted delete dialog.
 */
function countedDeleteScript(string $html): string
{
    preg_match_all('/<script>(.*?)<\/script>/s', $html, $scripts);

    return collect($scripts[1])->first(fn (string $script): bool => str_contains($script, 'function countedDelete('), '');
}

it('archives, asks for the password, refuses a wrong one and deletes with the right one', function () {
    [$project, $owner] = projectWithMember('owner');
    $this->actingAs($owner)->get(route('projects.show', $project))->assertSee('Archive it first');

    $this->post(route('projects.archive', $project))->assertSessionHasNoErrors();

    $this->get(route('projects.show', $project))
        ->assertSee('data-counted-delete="project"', false)
        ->assertSee('name="current_password"', false)->assertSee('data-delete-password', false);

    $counts = $this->getJson(route('projects.deletion-impact', $project))->assertOk()->json();
    $payload = ['confirm_tasks' => $counts['tasks'], 'confirm_subtasks' => $counts['subtasks']];

    $this->deleteJson(route('projects.destroy', $project), [...$payload, 'current_password' => 'wrong'])
        ->assertUnprocessable()->assertJsonValidationErrors('current_password');
    expect(Project::find($project->id))->not->toBeNull();

    $this->deleteJson(route('projects.destroy', $project), [...$payload, 'current_password' => 'password'])
        ->assertOk()->assertJsonPath('redirect', route('projects.index'));
    expect(Project::find($project->id))->toBeNull();
});

it('runs the dialog script: it loads and sends the delete with the password', function () {
    [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());
    $html = $this->actingAs($owner)->get(route('projects.show', $project))->assertOk()->getContent();
    $script = countedDeleteScript($html);
    $baseUrl = url('projects');

    expect($html)->toContain('x-data="countedDelete(\''.$baseUrl.'\')"')->toContain('@submit.prevent="submit()"')
        ->and($script)->not->toBe('');

    // Run it in Node with a stand-in browser: open the dialog, type, submit, and record the requests.
    $harness = <<<'JS'
        const calls = [];
        const answers = [
            { ok: true, status: 200, json: async () => ({ tasks: 0, subtasks: 0 }) },
            { ok: false, status: 422, json: async () => ({ errors: { current_password: ['The password is incorrect.'] } }) },
            { ok: true, status: 200, json: async () => ({ redirect: '/projects' }) },
        ];
        globalThis.document = { querySelector: () => ({ content: 'token' }) };
        globalThis.window = { location: {} };
        globalThis.fetch = async (url, options = {}) => { calls.push({ url, ...options }); return answers.shift(); };
        JS;
    $run = <<<JS

        (async () => {
            const dialog = countedDelete('{$baseUrl}');
            await dialog.show({ id: {$project->id}, name: 'P' });
            dialog.tasks = '0'; dialog.subtasks = '0';
            const beforePassword = dialog.confirmed;
            dialog.password = 'wrong';
            await dialog.submit();
            const error = dialog.error;
            dialog.password = 'password';
            await dialog.submit();
            console.log(JSON.stringify({ beforePassword, error, calls, href: window.location.href }));
        })();
        JS;

    $result = Process::input($harness."\n".$script.$run)->run(['node']);

    expect($result->successful())->toBeTrue($result->errorOutput());
    $out = json_decode($result->output(), true);
    $delete = $out['calls'][2];

    expect($out['beforePassword'])->toBeFalse()
        ->and($out['error'])->toBe('The password is incorrect.')
        ->and($delete['url'])->toBe(route('projects.destroy', $project))
        ->and($delete['method'])->toBe('DELETE')
        ->and(json_decode($delete['body'], true))->toBe(['confirm_tasks' => 0, 'confirm_subtasks' => 0, 'current_password' => 'password'])
        ->and($out['href'])->toBe('/projects');
})->skip(fn (): bool => ! Process::run(['node', '--version'])->successful(), 'Node is not installed');
