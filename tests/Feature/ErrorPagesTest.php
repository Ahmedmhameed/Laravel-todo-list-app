<?php

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;

/**
 * G33: error pages in the app layout, no stack trace in production, and the return after sign-in.
 */
beforeEach(function () {
    config(['app.debug' => false]);
    Route::middleware('web')->group(function () {
        Route::get('_test/expired', fn () => throw new TokenMismatchException);
        Route::get('_test/broken', fn () => throw new RuntimeException('secret detail'));
        Route::get('_test/forbidden', fn () => abort(403));
    });
    Route::getRoutes()->refreshNameLookups();
});

dataset('errors', [
    '404' => ['/_test/nothing-here', 404, 'Page not found'],
    '403' => ['/_test/forbidden', 403, 'Not allowed'],
    '419' => ['/_test/expired', 419, 'This page expired'],
    '500' => ['/_test/broken', 500, 'Something went wrong'],
]);

it('shows its own page with a way to sign in', function (string $url, int $status, string $heading) {
    $this->get($url)->assertStatus($status)->assertSee($heading)->assertSee('data-error-page="'.$status.'"', false)
        ->assertSee('name="csrf-token"', false)->assertSee('href="'.route('login').'"', false)
        ->assertDontSee('secret detail')->assertDontSee('RuntimeException')->assertDontSee('Stack trace')->assertDontSee('vendor/laravel');
})->with('errors');

it('links a signed-in user to the dashboard', function (string $url, int $status, string $heading) {
    $this->actingAs(User::factory()->create())->get($url)->assertStatus($status)->assertSee($heading)
        ->assertSee('href="'.route('dashboard.index').'"', false)->assertDontSee('secret detail');
})->with('errors');

it('uses them for a hidden record and a refused action', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create();
    $project = Project::factory()->create(['team_id' => $team->id, 'created_by' => $team->owner_id]);

    $this->actingAs($user)->get(route('projects.show', $project))->assertNotFound()->assertSee('data-error-page="404"', false);

    $team->members()->attach($user, ['role' => 'viewer', 'joined_at' => now()]);
    $this->post(route('teams.archive', $team))->assertForbidden()->assertSee('data-error-page="403"', false);
});

it('returns a guest to the page they asked for', function (string $path) {
    $user = User::factory()->create();

    $this->get($path)->assertRedirect(route('login'));
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(url($path));
})->with(['/tasks', '/dashboard/calendar?view=week']);

it('ignores an intended URL outside this app', function (string $intended) {
    $user = User::factory()->create();

    $this->withSession(['url.intended' => $intended])->post('/login?intended='.urlencode($intended), ['email' => $user->email, 'password' => 'password', 'intended' => $intended])
        ->assertRedirect('/dashboard');
})->with(['https://evil.example/tasks', '//evil.example', 'http://localhost.evil.example/', 'http://localhost@evil.example/', 'javascript:alert(1)']);

it('does not take an outside referer as the page to return to', function () {
    $user = User::factory()->create();

    $this->from('https://evil.example/form')->post(route('teams.store'), ['name' => 'X'])->assertRedirect(route('login'));
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
});

it('sends a signed-in user from the front page to the dashboard', function () {
    $this->get('/')->assertOk()->assertSee('name="password"', false);
    $this->actingAs(User::factory()->create())->get('/')->assertRedirect(route('dashboard.index'));
});
