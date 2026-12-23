<?php

use App\Models\Team;
use App\Models\User;

/**
 * G44: the sidebar links to Calendar and Activity, for every signed-in role.
 */
function sidebarOf(string $html): string
{
    preg_match('/<aside\b.*?<\/aside>/s', $html, $match);

    return $match[0] ?? '';
}

it('links to Calendar and Activity in the sidebar', function (string $role) {
    $user = User::factory()->create();
    Team::factory()->create()->members()->attach($user, ['role' => $role, 'joined_at' => now()]);

    $sidebar = sidebarOf($this->actingAs($user)->get(route('dashboard.index'))->assertOk()->getContent());

    expect($sidebar)->toContain('href="'.route('dashboard.calendar', [], false).'"')
        ->toContain('href="'.route('dashboard.activity', [], false).'"');

    $this->get(route('dashboard.calendar'))->assertOk();
    $this->get(route('dashboard.activity'))->assertOk();
})->with(['owner', 'admin', 'member', 'viewer']);

it('marks the page that is open', function (string $route) {
    $sidebar = sidebarOf($this->actingAs(User::factory()->create())->get(route($route))->getContent());

    preg_match('/<a href="'.preg_quote(route($route, [], false), '/').'" class="([^"]*)"/s', $sidebar, $link);

    expect($link[1] ?? '')->toContain('text-primary');
})->with(['dashboard.calendar', 'dashboard.activity']);

it('shows no sidebar links to a signed-out visitor', function () {
    $this->get(route('login'))->assertOk()
        ->assertDontSee('<aside', false)
        ->assertDontSee(route('dashboard.calendar', [], false).'"', false)
        ->assertDontSee(route('dashboard.activity', [], false).'"', false);

    $this->get(route('dashboard.calendar'))->assertRedirect(route('login'));
    $this->get(route('dashboard.activity'))->assertRedirect(route('login'));
});
