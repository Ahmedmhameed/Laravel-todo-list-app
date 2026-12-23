<?php

use App\Models\Project;
use Dom\HTMLDocument;

/**
 * G49: the project workspace header has an Edit control for those who may edit the project.
 */
it('shows Edit to owners and admins only', function (string $role, bool $sees) {
    [$project, $user] = projectWithMember($role);

    $html = $this->actingAs($user)->get(route('dashboard.project-workspace', $project))->assertOk()->getContent();
    $page = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $control = $page->querySelector('[data-project-edit]');

    expect($control !== null)->toBe($sees)
        ->and(str_contains($html, 'Edit Project'))->toBe($sees);

    if ($sees) {
        // The dialog has its own scope, apart from the task edit dialog's `editOpen`.
        $scope = $page->querySelector('[data-project-edit-scope]');

        expect($control->getAttribute('@click'))->toBe("\$dispatch('open-project-edit')")
            ->and($scope->getAttribute('@open-project-edit.window'))->toBe('editOpen = true')
            ->and($scope->getAttribute('x-data'))->toContain('editProject', (string) $project->id)
            ->and($scope->querySelector('form input[name="_method"]')->getAttribute('value'))->toBe('PUT');
    }
})->with([['owner', true], ['admin', true], ['member', false], ['viewer', false]]);

it('shows no Edit control on an archived project', function () {
    [$project, $owner] = projectWithMember('owner', Project::factory()->archived()->create());

    $html = $this->actingAs($owner)->get(route('dashboard.project-workspace', $project))->assertOk()->getContent();

    expect($html)->not->toContain('data-project-edit');
});
