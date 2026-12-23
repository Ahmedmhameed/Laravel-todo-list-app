<?php

use App\Models\Project;
use Dom\HTMLDocument;

/**
 * G50: the deadline typed in a project form is saved as the project's due date. The tests post
 * under the names the rendered forms really use.
 */
function deadlineFieldName(string $html, string $form): string
{
    $input = HTMLDocument::createFromString($html, LIBXML_NOERROR)->querySelector($form.' input[type="date"]:not([name="start_date"])');

    return $input->getAttribute('name');
}

it('keeps the deadline of a project created through the form', function () {
    [$team, $user] = teamWithMember('owner');
    $html = $this->actingAs($user)->get(route('projects.index'))->assertOk()->getContent();
    $field = deadlineFieldName($html, '#createProjectForm');

    expect($field)->toBe('due_date');

    $this->post(route('projects.store'), ['team_id' => $team->id, 'name' => 'Dated', $field => '2027-03-15'])
        ->assertSessionHasNoErrors();

    expect(Project::where('name', 'Dated')->sole()->due_date?->format('Y-m-d'))->toBe('2027-03-15');
});

it('saves an edited deadline', function () {
    [$project, $user] = projectWithMember('owner');
    $html = $this->actingAs($user)->get(route('projects.index'))->getContent();
    $field = deadlineFieldName($html, 'form:has(input[value="PUT"])');

    $this->put(route('projects.update', $project), ['name' => $project->name, $field => '2027-04-20'])
        ->assertSessionHasNoErrors();

    expect($project->fresh()->due_date?->format('Y-m-d'))->toBe('2027-04-20');
});

it('shows the deadline on the project list and workspace', function () {
    [$project, $user] = projectWithMember('owner', Project::factory()->create(['due_date' => '2027-03-15']));

    $card = HTMLDocument::createFromString($this->actingAs($user)->get(route('projects.index'))->getContent(), LIBXML_NOERROR)
        ->querySelector('[data-project-id="'.$project->id.'"]');

    expect($card->textContent)->toContain('Due Mar 15, 2027');

    $this->get(route('projects.show', $project))->assertSee('Due Mar 15, 2027');
});
