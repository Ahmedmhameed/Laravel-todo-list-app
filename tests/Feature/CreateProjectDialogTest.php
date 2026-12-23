<?php

use App\Models\Project;
use Dom\HTMLDocument;

/**
 * G49: Create Project has no icon control and no public switch, and the accent colour chosen
 * there is applied to the new project's card and header.
 */
function createProjectDom(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

it('has no Change Icon control and no Public Project switch', function () {
    [$team, $user] = teamWithMember('owner');

    foreach ([route('projects.index'), route('teams.show', $team)] as $url) {
        $html = $this->actingAs($user)->get($url)->assertOk()->getContent();
        $form = createProjectDom($html)->querySelector('#createProjectForm');

        expect($html)->not->toContain('Change Icon', 'Public Project', 'Visible to everyone', 'Project Icon')
            ->and($form->querySelectorAll('input[type="checkbox"]')->length)->toBe(0)
            ->and($form->querySelectorAll('input[type="radio"][name="color"]')->length)->toBe(6);
    }
});

it('applies the chosen colour to the card and the header', function (string $color, string $class) {
    [$team, $user] = teamWithMember('owner');

    $this->actingAs($user)->post(route('projects.store'), ['team_id' => $team->id, 'name' => 'Tinted', 'color' => $color])
        ->assertSessionHasNoErrors();
    $project = Project::where('name', 'Tinted')->sole();

    expect($project->color)->toBe($color);

    $card = createProjectDom($this->get(route('projects.index'))->getContent())
        ->querySelector('[data-project-id="'.$project->id.'"] [data-project-accent]');
    $header = createProjectDom($this->get(route('projects.show', $project))->getContent())
        ->querySelector('[data-initials-tile]');

    expect($card->getAttribute('class'))->toContain($class)
        ->and($header->getAttribute('class'))->toContain($class);
})->with([
    ['primary', 'bg-primary'],
    ['secondary', 'bg-secondary'],
    ['tertiary', 'bg-tertiary'],
    ['error', 'bg-error'],
    ['emerald', 'bg-emerald-400'],
    ['amber', 'bg-amber-400'],
]);

it('keeps a stored hex colour and ignores anything else', function (?string $color, ?string $style) {
    [$team, $user] = teamWithMember('owner');
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $user->id, 'color' => $color]);

    $header = createProjectDom($this->actingAs($user)->get(route('projects.show', $project))->getContent())
        ->querySelector('[data-initials-tile]');

    expect($header->getAttribute('style'))->toBe($style);
})->with([
    ['#10b981', 'background-color: #10b981'],
    ['red;position:fixed', 'background-color: #6366f1'],
    [null, 'background-color: #6366f1'],
]);
