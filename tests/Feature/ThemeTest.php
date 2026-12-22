<?php

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Facades\DB;

/**
 * G29: light, dark or system (default), set on the html element before anything is painted.
 */
function themed(string $theme): User
{
    $user = User::factory()->create();
    UserSetting::create(['user_id' => $user->id, 'theme' => $theme]);

    return $user;
}

/**
 * @return array{0: string, 1: bool} the html tag, and whether the page asks the system
 */
function themeOf(string $html): array
{
    preg_match('/<html[^>]*>/', $html, $tag);

    return [$tag[0], str_contains($html, 'prefers-color-scheme')];
}

it('renders the saved theme', function (string $theme, bool $dark, bool $asksSystem) {
    [$tag, $asks] = themeOf($this->actingAs(themed($theme))->get(route('dashboard.index'))->getContent());

    expect(str_contains($tag, 'class="dark"'))->toBe($dark)
        ->and($tag)->toContain('data-theme="'.$theme.'"')
        ->and($asks)->toBe($asksSystem);
})->with([
    'dark' => ['dark', true, false],
    'light' => ['light', false, false],
    'system' => ['system', false, true],
]);

it('follows the system for a guest and for a user who never chose', function () {
    foreach ([$this->get('/login'), $this->actingAs(User::factory()->create())->get(route('dashboard.index'))] as $response) {
        [$tag, $asks] = themeOf($response->getContent());

        expect($tag)->toContain('data-theme="system"')->and($asks)->toBeTrue();
    }
});

it('sets the class before the stylesheet loads, so nothing flashes', function () {
    $html = $this->get('/login')->getContent();

    expect(strpos($html, 'prefers-color-scheme'))->toBeLessThan(strpos($html, '<body'))
        ->and(strpos($html, 'prefers-color-scheme'))->toBeLessThan(strpos($html, '<style'));
});

it('saves each choice from the settings page', function (string $theme) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.settings.update'), ['first_name' => 'A', 'email' => $user->email, 'theme' => $theme])
        ->assertSessionHasNoErrors();

    expect($user->settings()->value('theme'))->toBe($theme);
})->with(['light', 'dark', 'system']);

it('makes system the default and moves the unused light default to it', function () {
    $user = User::factory()->create();
    DB::table('user_settings')->insert(['user_id' => $user->id]);
    expect(DB::table('user_settings')->value('theme'))->toBe('system');

    $migration = require database_path('migrations/2026_12_22_150000_default_theme_to_system.php');
    $migration->down();
    DB::table('user_settings')->update(['theme' => 'light']);
    $migration->up();

    expect(DB::table('user_settings')->value('theme'))->toBe('system')
        ->and(DB::table('user_settings')->count())->toBe(1);
});
