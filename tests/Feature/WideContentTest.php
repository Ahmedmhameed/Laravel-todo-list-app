<?php

use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Dom\Element;
use Dom\HTMLDocument;

/**
 * G45: below 768 px wide content scrolls inside its own container, not the page. These read the
 * markup; the scrolling itself is checked by hand.
 */
beforeEach(function () {
    $this->user = User::factory()->create();
    $this->team = Team::factory()->create(['owner_id' => $this->user->id]);
    $this->team->members()->attach($this->user, ['role' => 'owner', 'joined_at' => now()]);
});

function widePage(User $user, string $url): HTMLDocument
{
    $html = test()->actingAs($user)->get($url)->assertOk()->getContent();

    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

/**
 * The closest element around this one, inside `main`, that scrolls sideways.
 */
function scrollContainer(Element $element): ?Element
{
    for ($node = $element->parentElement; $node && $node->tagName !== 'MAIN'; $node = $node->parentElement) {
        if ($node->classList->contains('overflow-x-auto')) {
            return $node;
        }
    }

    return null;
}

/**
 * Nothing on the body or on `main` lets the page itself grow or scroll sideways.
 */
function expectNoSidewaysPage(HTMLDocument $page): void
{
    foreach (['body', 'main'] as $selector) {
        expect($page->querySelector($selector)->getAttribute('class'))
            ->not->toMatch('/(?<![\w-])(overflow-x-auto|overflow-x-scroll|overflow-auto|w-screen|w-max|min-w-\[)/');
    }

    expect($page->querySelector('body')->classList->contains('overflow-x-hidden'))->toBeTrue();
}

it('scrolls the calendar inside its own container', function (string $view) {
    $page = widePage($this->user, route('dashboard.calendar', ['view' => $view]));
    $day = $page->querySelector('[data-calendar-day]');
    $container = scrollContainer($day);

    expect($container)->not->toBeNull()
        ->and($container->textContent)->toContain('Sun', 'Sat')
        ->and($day->parentElement->classList->contains('grid-cols-7'))->toBeTrue()
        ->and($day->parentElement->parentElement->getAttribute('class'))->toBe('max-md:min-w-[700px]');

    expectNoSidewaysPage($page);
})->with(['month', 'week']);

it('scrolls every report table inside its own container', function () {
    Task::factory()->create(['user_id' => $this->user->id, 'project_id' => null, 'status' => 'backlog']);
    $project = $this->team->projects()->create(['created_by' => $this->user->id, 'name' => 'Site', 'slug' => 'site', 'status' => 'active']);
    Task::factory()->create(['user_id' => $this->user->id, 'project_id' => $project->id, 'status' => 'completed', 'completed_at' => now()]);
    Task::factory()->create(['user_id' => $this->user->id, 'project_id' => $project->id, 'status' => 'backlog', 'due_date' => today()->subDays(3)]);

    $page = widePage($this->user, route('teams.reports', $this->team));
    $tables = $page->querySelectorAll('main table');

    expect($tables->length)->toBe(4);

    foreach ($tables as $table) {
        expect(scrollContainer($table))->not->toBeNull()
            ->and($table->parentElement->getAttribute('class'))->toBe('max-md:min-w-[32rem]');
    }

    expectNoSidewaysPage($page);
});

it('scrolls the tasks table inside its own container', function () {
    Task::factory()->create(['user_id' => $this->user->id, 'project_id' => null]);

    $page = widePage($this->user, route('dashboard.tasks'));

    expect(scrollContainer($page->querySelector('main table')))->not->toBeNull();

    expectNoSidewaysPage($page);
});

it('lets the calendar toolbar wrap instead of widening the page', function () {
    $page = widePage($this->user, route('dashboard.calendar'));

    expect($page->querySelector('main h1')->parentElement->classList->contains('flex-wrap'))->toBeTrue();
});
