<?php

use App\Models\Task;
use App\Models\User;

// G56: a fixed Wednesday noon, so no date here depends on when the test runs.
beforeEach(fn () => $this->travelTo('2026-06-17 12:00:00'));

/**
 * The "Tasks completed this week" bars. A percentage height needs a parent with a height of its
 * own, so the test checks that chain as well as the figure on each bar.
 *
 * @return DOMNodeList<DOMElement>
 */
function weekChartColumns(User $user): DOMNodeList
{
    $html = test()->actingAs($user)->get(route('dashboard.index'))->assertOk()->getContent();

    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    return elementsAt(new DOMXPath($dom), '//*[@data-week-chart]/*[@data-week-day]');
}

/**
 * @return array{label: string, count: string, height: string, classes: array{column: string, track: string, bar: string}}
 */
function weekColumn(DOMElement $column): array
{
    $xpath = new DOMXPath($column->ownerDocument);
    $bar = elementsAt($xpath, './/*[@data-week-bar]', $column)->item(0);
    preg_match('/height:\s*([\d.]+%)/', $bar->getAttribute('style'), $height);

    return [
        'label' => trim(elementsAt($xpath, './/*[@data-week-label]', $column)->item(0)->textContent),
        'count' => trim(elementsAt($xpath, './/*[@data-week-count]', $column)->item(0)->textContent),
        'height' => $height[1] ?? '',
        'classes' => [
            'column' => $column->getAttribute('class'),
            'track' => $bar->parentNode instanceof DOMElement ? $bar->parentNode->getAttribute('class') : '',
            'bar' => $bar->getAttribute('class'),
        ],
    ];
}

it('draws one bar per day, sized by its count, with the day and the number', function () {
    $user = User::factory()->create();
    Task::factory()->count(2)->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'completed', 'completed_at' => now()]);
    Task::factory()->create(['user_id' => $user->id, 'project_id' => null, 'status' => 'completed', 'completed_at' => now()->subDay()]);

    $columns = collect(iterator_to_array(weekChartColumns($user)))->map(fn (DOMElement $column) => weekColumn($column));

    expect($columns)->toHaveCount(7)
        ->and($columns->pluck('label')->all())->toBe(collect(range(6, 0))->map(fn (int $ago) => now()->subDays($ago)->format('D'))->all())
        ->and($columns->pluck('count')->all())->toBe(['0', '0', '0', '0', '0', '1', '2'])
        ->and($columns->pluck('height')->all())->toBe(['0%', '0%', '0%', '0%', '0%', '50%', '100%']);
});

it('gives the bars a height to be a percentage of, in one colour', function () {
    $column = weekColumn(weekChartColumns(User::factory()->create())->item(0));

    expect($column['classes']['column'])->toContain('h-full')
        ->and($column['classes']['track'])->toContain('flex-1')->toContain('relative')
        ->and($column['classes']['bar'])->toContain('absolute')->toContain('bottom-0')->toContain('bg-primary');
});

it('shows an empty bar with its label and a zero for a day with nothing completed', function () {
    $columns = weekChartColumns(User::factory()->create());

    expect($columns)->toHaveCount(7);

    foreach ($columns as $column) {
        $day = weekColumn($column);

        // The two-pixel minimum keeps the empty bar visible on the baseline.
        expect($day['count'])->toBe('0')
            ->and($day['height'])->toBe('0%')
            ->and($day['label'])->not->toBeEmpty()
            ->and($day['classes']['bar'])->toContain('min-h-[2px]');
    }
});
