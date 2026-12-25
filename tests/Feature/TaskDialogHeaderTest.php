<?php

use App\Models\Project;
use App\Models\Task;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * Below 768 px the task dialog's Edit and Delete show their icon only, so the title and the
 * status line keep their room. The words stay as the buttons' names (G55).
 */
it('gives the task title room on a narrow screen', function () {
    [, $user] = teamWithMember('owner');
    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $header = $page->querySelector('#task-details-heading')->closest('.justify-between');

    expect($header->innerHTML)->toContain('@click="openEdit()"')->toContain('<span class="max-md:sr-only">Edit</span>');

    $task = Task::factory()->create(['user_id' => $user->id, 'project_id' => null]);
    expect($this->actingAs($user)->get(route('tasks.delete-button', $task))->assertOk()->getContent())
        ->toContain('<span class="max-md:sr-only">Delete</span>');
});

/** G59: below 480 px the buttons sit under the title and project name instead of beside them. */
it('stacks the header buttons under the project name below 480 px', function () {
    [, $user] = teamWithMember('owner');
    $page = HTMLDocument::createFromString($this->actingAs($user)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $header = $page->querySelector('#task-details-heading')->closest('.justify-between');
    $buttons = $header->lastElementChild;
    $classes = fn (Element $element): array => preg_split('/\s+/', trim($element->getAttribute('class')));

    // The title block comes first in the header, so a column puts the buttons below it.
    expect($buttons->querySelector('[aria-label="Close dialog"]'))->not->toBeNull()
        ->and($header->firstElementChild->querySelector('#task-details-heading'))->not->toBeNull()
        ->and($classes($header))->toContain('max-[480px]:flex-col', 'max-[480px]:items-stretch')
        ->and($classes($buttons))->toContain('max-[480px]:justify-end')
        // The desktop layout is the same as before.
        ->and($classes($header))->toContain('flex', 'items-start', 'justify-between')
        ->and($classes($header))->not->toContain('flex-col');
});

/**
 * The text size and weight a button ends up with: an `!important` utility beats a plain one,
 * and no weight class means the normal weight it inherits. A size or weight behind a
 * breakpoint or other variant is returned too, because G60 wants one size at every width.
 *
 * @return array{size: list<string>, weight: list<string>, variants: list<string>}
 */
function textStyleOf(Element $button): array
{
    $classes = preg_split('/\s+/', trim($button->getAttribute('class')));
    $size = 'text-(?:xs|sm|base|lg|xl|[2-9]xl|label-md|body-md)';
    $weight = 'font-(?:thin|extralight|light|normal|medium|semibold|bold|extrabold|black)';
    $effective = function (string $utility) use ($classes): array {
        $important = preg_grep("/^(?:!{$utility}|{$utility}!)$/", $classes);
        $found = $important === [] ? preg_grep("/^{$utility}$/", $classes) : $important;

        return array_values(array_unique(array_map(fn (string $class): string => trim($class, '!'), $found)));
    };

    return [
        'size' => $effective($size),
        'weight' => $effective($weight) ?: ['font-normal'],
        'variants' => array_values(preg_grep("/:!?(?:{$size}|{$weight})!?$/", $classes)),
    ];
}

/** G60: Edit is part of the page, Delete is the fragment the dialog fetches for the task. */
it('gives Edit and Delete the same text size and weight', function (string $role, bool $disabled) {
    [$team, $owner] = teamWithMember('owner');
    [, $viewer] = $role === 'owner' ? [$team, $owner] : teamWithMember($role, $team);
    $project = Project::factory()->create(['team_id' => $team->id]);
    $task = projectTask($project, $owner);

    $page = HTMLDocument::createFromString($this->actingAs($viewer)->get(route('tasks.index'))->assertOk()->getContent(), LIBXML_NOERROR);
    $template = $page->querySelector('#task-details-heading')->closest('.justify-between')->querySelector('template');
    $edit = HTMLDocument::createFromString($template->innerHTML, LIBXML_NOERROR)->querySelector('button');
    $delete = HTMLDocument::createFromString($this->actingAs($viewer)->get(route('tasks.delete-button', $task))->assertOk()->getContent(), LIBXML_NOERROR)
        ->querySelector('[data-ability-control]');

    expect($edit->textContent)->toContain('Edit')
        ->and($delete->hasAttribute('disabled'))->toBe($disabled)
        ->and(textStyleOf($edit))->toBe(['size' => ['text-sm'], 'weight' => ['font-normal'], 'variants' => []])
        ->and(textStyleOf($delete))->toBe(textStyleOf($edit));
})->with([
    'Delete enabled' => ['owner', false],
    'Delete disabled' => ['member', true],
]);
