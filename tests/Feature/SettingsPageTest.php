<?php

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Support\Facades\Notification;

/**
 * Walkthrough bug 1: the form and the route agree on the method, checkboxes send "on" or 0,
 * and a failed validation shows a message.
 */
beforeEach(fn () => Notification::fake());

function settingsPageFields(array $overrides = []): array
{
    return array_merge(['first_name' => 'Sam', 'last_name' => 'Lee', 'email' => 'sam@example.com', 'theme' => 'system', 'current_password' => 'password'], $overrides);
}

it('renders a form whose method the route accepts', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('dashboard.settings'))->assertOk()->getContent();

    preg_match('/<form[^>]*action="[^"]*dashboard\/settings"[^>]*>(.*?)<\/form>/s', $html, $form);

    expect($form)->not->toBeEmpty()
        ->and($form[1])->not->toContain('name="_method"')
        ->and(app('router')->getRoutes()->match(request()->create(route('dashboard.settings.update'), 'POST'))->getName())->toBe('dashboard.settings.update');
});

it('saves name, email and theme', function (string $theme) {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPageFields(['theme' => $theme]))->assertSessionHasNoErrors()->assertRedirect();

    expect($user->fresh()->name)->toBe('Sam Lee')->and($user->fresh()->email)->toBe('sam@example.com')
        ->and($user->fresh()->settings->theme)->toBe($theme);
})->with(['light', 'dark', 'system']);

it('accepts the "on" a checked checkbox sends', function (string $field) {
    $user = User::factory()->create();
    UserSetting::create(['user_id' => $user->id, $field => false]);

    $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPageFields([$field => 'on']))->assertSessionHasNoErrors();

    expect($user->fresh()->settings->{$field})->toBeTruthy();
})->with(['email_notifications', 'push_notifications']);

it('turns a toggle off when the form sends 0', function (string $field) {
    $user = User::factory()->create();
    UserSetting::create(['user_id' => $user->id, $field => true]);

    $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPageFields([$field => '0']))->assertSessionHasNoErrors();

    expect($user->fresh()->settings->{$field})->toBeFalsy();
})->with(['email_notifications', 'push_notifications']);

it('keeps the other toggle when only one is sent', function () {
    $user = User::factory()->create();
    UserSetting::create(['user_id' => $user->id, 'email_notifications' => true, 'push_notifications' => true]);

    $this->actingAs($user)->post(route('dashboard.settings.update'), settingsPageFields(['push_notifications' => '0']));

    expect($user->fresh()->settings->email_notifications)->toBeTruthy()->and($user->fresh()->settings->push_notifications)->toBeFalsy();
});

it('sends a 0 before each checkbox so an unchecked toggle is saved, and has one field per toggle', function () {
    $html = $this->actingAs(User::factory()->create())->get(route('dashboard.settings'))->assertOk()->getContent();

    foreach (['email_notifications', 'push_notifications'] as $field) {
        expect(substr_count($html, 'name="'.$field.'" value="0"'))->toBe(1)
            ->and(substr_count($html, 'type="checkbox" name="'.$field.'"'))->toBe(1);
    }
});

it('shows a visible message when validation fails, and keeps the input', function () {
    $user = User::factory()->create(['email' => 'keep@example.com']);

    $response = $this->actingAs($user)->from(route('dashboard.settings'))
        ->post(route('dashboard.settings.update'), settingsPageFields(['email' => 'not-an-email', 'first_name' => '']));

    $response->assertRedirect(route('dashboard.settings'))->assertSessionHasErrors(['email', 'first_name']);

    $page = $this->actingAs($user)->from(route('dashboard.settings'))
        ->followingRedirects()
        ->post(route('dashboard.settings.update'), settingsPageFields(['email' => 'not-an-email']));

    $page->assertSee('data-settings-errors', false)->assertSee('valid email', false);
    expect($user->fresh()->email)->toBe('keep@example.com');
});

it('shows a confirmation after a save', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->from(route('dashboard.settings'))->followingRedirects()
        ->post(route('dashboard.settings.update'), settingsPageFields(['email' => $user->email]))->assertSee('data-settings-status', false)->assertSee('Settings saved');
});
