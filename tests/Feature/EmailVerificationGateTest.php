<?php

use App\Models\Task;
use App\Models\User;

dataset('app routes', [
    'dashboard' => ['get', 'dashboard.index'],
    'dashboard tasks' => ['get', 'dashboard.tasks'],
    'dashboard projects' => ['get', 'dashboard.projects'],
    'dashboard teams' => ['get', 'dashboard.teams'],
    'dashboard calendar' => ['get', 'dashboard.calendar'],
    'dashboard settings' => ['get', 'dashboard.settings'],
    'tasks index' => ['get', 'tasks.index'],
    'projects index' => ['get', 'projects.index'],
    'teams index' => ['get', 'teams.index'],
    'task store' => ['post', 'tasks.store'],
    'project store' => ['post', 'projects.store'],
    'team store' => ['post', 'teams.store'],
    'settings update' => ['post', 'dashboard.settings.update'],
]);

it('sends unverified users to the verification notice', function (string $method, string $route) {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->{$method}(route($route))->assertRedirect(route('verification.notice'));
})->with('app routes');

it('lets verified users through', function (string $route) {
    $this->actingAs(User::factory()->create())->get(route($route))->assertOk();
})->with(['dashboard.index', 'dashboard.tasks', 'tasks.index', 'projects.index', 'teams.index']);

it('does not let an unverified user change a task', function () {
    $user = User::factory()->unverified()->create();
    $task = Task::factory()->personal()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->delete(route('tasks.destroy', $task))
        ->assertRedirect(route('verification.notice'));

    expect(Task::find($task->id))->not->toBeNull();
});

it('still shows guests the login page', function () {
    $this->get(route('dashboard.index'))->assertRedirect(route('login'));
});

it('keeps the verification notice reachable for unverified users', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('verification.notice'))
        ->assertOk();
});
