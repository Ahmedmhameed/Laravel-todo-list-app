<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectMemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskStatusController;
use App\Http\Controllers\TaskWatcherController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamInvitationController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\TeamTagController;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;

// These ids are numeric. PostgreSQL raises an error, not a 404, on anything else.
foreach (['team', 'project', 'task', 'event'] as $parameter) {
    Route::pattern($parameter, '[0-9]+');
}

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard.index') : view('auth.login'));

// Public, for visitors who have no account yet (G28).
Route::view('terms', 'legal.terms')->name('terms');
Route::view('privacy', 'legal.privacy')->name('privacy');

// Signed-in users only, checked in the controller so that a guest gets 404 and not a redirect (G38).
Route::get('avatars/{file}', [AvatarController::class, 'show'])->where('file', '[A-Za-z0-9]+\.[a-z]+')->name('avatars.show');

Route::group([
    'as' => 'dashboard.',
    'prefix' => 'dashboard',
    'middleware' => ['auth', 'verified'],
], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('project-workspace');
    Route::get('/teams', [TeamController::class, 'index'])->name('teams');
    Route::get('/teams/{team}', [TeamController::class, 'show'])->name('team-workspace');
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/avatar', [AvatarController::class, 'store'])->name('avatar.store');
    Route::delete('/settings/avatar', [AvatarController::class, 'destroy'])->name('avatar.destroy');
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity');
    Route::delete('/account', [AccountController::class, 'destroy'])->name('account.destroy');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
});

Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::get('calendar/tasks/{task}', [CalendarController::class, 'task'])->name('calendar.task');
    Route::post('events', [EventController::class, 'store'])->name('events.store');
    Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::patch('events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::get('trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('tasks/{task}/restore', [TaskController::class, 'restore'])->withTrashed()->name('tasks.restore');
    Route::get('tasks/{task}/delete-button', [TaskController::class, 'deleteButton'])->name('tasks.delete-button');
    Route::get('tasks/{task}/move-preview', [TaskController::class, 'movePreview'])->name('tasks.move-preview');
    Route::get('tasks/{task}/comments', [TaskCommentController::class, 'index'])->name('tasks.comments.index');
    Route::post('tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('tasks.comments.store');
    Route::patch('tasks/{task}/comments/{comment}', [TaskCommentController::class, 'update'])->whereNumber('comment')->name('tasks.comments.update');
    Route::delete('tasks/{task}/comments/{comment}', [TaskCommentController::class, 'destroy'])->whereNumber('comment')->name('tasks.comments.destroy');
    Route::get('tasks/{task}/watchers', [TaskWatcherController::class, 'index'])->name('tasks.watchers.index');
    Route::post('tasks/{task}/watch', [TaskWatcherController::class, 'store'])->name('tasks.watch');
    Route::delete('tasks/{task}/watch', [TaskWatcherController::class, 'destroy'])->name('tasks.unwatch');
    Route::get('tasks/{task}/subtasks', [SubtaskController::class, 'index'])->name('tasks.subtasks.index');
    Route::post('tasks/{task}/subtasks', [SubtaskController::class, 'store'])->name('tasks.subtasks.store');
    Route::get('tasks/{task}/checklist', [ChecklistController::class, 'index'])->name('tasks.checklist.index');
    Route::post('tasks/{task}/checklist', [ChecklistController::class, 'store'])->name('tasks.checklist.store');
    Route::patch('tasks/{task}/checklist/{item}', [ChecklistController::class, 'update'])->whereNumber('item')->name('tasks.checklist.update');
    Route::post('tasks/{task}/checklist/{item}/toggle', [ChecklistController::class, 'toggle'])->whereNumber('item')->name('tasks.checklist.toggle');
    Route::post('tasks/{task}/checklist/{item}/move', [ChecklistController::class, 'move'])->whereNumber('item')->name('tasks.checklist.move');
    Route::delete('tasks/{task}/checklist/{item}', [ChecklistController::class, 'destroy'])->whereNumber('item')->name('tasks.checklist.destroy');
    Route::patch('tasks/{task}/status', [TaskStatusController::class, 'update'])->name('tasks.status');
    Route::resource('tasks', TaskController::class)->except(['create', 'show', 'edit']);
    // There is no task page. Without this, the update and delete URL would answer a GET with 405.
    Route::get('tasks/{task}', fn () => abort(404));
    Route::get('projects/{project}/deletion-impact', [ProjectController::class, 'deletionImpact'])->name('projects.deletion-impact');
    Route::post('projects/{project}/archive', [ProjectController::class, 'archive'])->name('projects.archive');
    Route::post('projects/{project}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::patch('projects/{project}/members/{member}', [ProjectMemberController::class, 'update'])->whereNumber('member')->name('projects.members.update');
    Route::delete('projects/{project}/members/{member}', [ProjectMemberController::class, 'destroy'])->whereNumber('member')->name('projects.members.destroy');
    Route::resource('projects', ProjectController::class)->except(['create', 'edit']);
    Route::get('teams/{team}/deletion-impact', [TeamController::class, 'deletionImpact'])->name('teams.deletion-impact');
    Route::patch('teams/{team}/members/{member}', [TeamMemberController::class, 'update'])->whereNumber('member')->name('teams.members.update');
    Route::delete('teams/{team}/members/{member}', [TeamMemberController::class, 'destroy'])->whereNumber('member')->name('teams.members.destroy');
    Route::post('teams/{team}/invitations', [TeamInvitationController::class, 'store'])->name('teams.invitations.store');
    Route::post('teams/{team}/invitations/{invitation}/resend', [TeamInvitationController::class, 'resend'])->whereNumber('invitation')->name('teams.invitations.resend');
    Route::delete('teams/{team}/invitations/{invitation}', [TeamInvitationController::class, 'revoke'])->whereNumber('invitation')->name('teams.invitations.revoke');
    Route::get('invitations/{token}', [InvitationController::class, 'show'])->name('invitations.show');
    Route::post('invitations/{invitation}/accept', [InvitationController::class, 'accept'])->whereNumber('invitation')->name('invitations.accept');
    Route::post('invitations/{invitation}/decline', [InvitationController::class, 'decline'])->whereNumber('invitation')->name('invitations.decline');
    Route::post('teams/{team}/leave', [TeamMemberController::class, 'leave'])->name('teams.leave');
    Route::post('teams/{team}/transfer-ownership', [TeamMemberController::class, 'transfer'])->name('teams.transfer');
    Route::post('teams/{team}/archive', [TeamController::class, 'archive'])->name('teams.archive');
    Route::post('teams/{team}/restore', [TeamController::class, 'restore'])->name('teams.restore');
    Route::get('teams/{team}/reports', [ReportController::class, 'index'])->name('teams.reports');
    Route::get('teams/{team}/reports/export', [ReportController::class, 'export'])->name('teams.reports.export');
    Route::get('teams/{team}/tags', [TeamTagController::class, 'index'])->name('teams.tags.index');
    Route::post('teams/{team}/labels', [TeamTagController::class, 'storeLabel'])->name('teams.labels.store');
    Route::patch('teams/{team}/labels/{label}', [TeamTagController::class, 'updateLabel'])->whereNumber('label')->name('teams.labels.update');
    Route::delete('teams/{team}/labels/{label}', [TeamTagController::class, 'destroyLabel'])->whereNumber('label')->name('teams.labels.destroy');
    Route::post('teams/{team}/categories', [TeamTagController::class, 'storeCategory'])->name('teams.categories.store');
    Route::patch('teams/{team}/categories/{category}', [TeamTagController::class, 'updateCategory'])->whereNumber('category')->name('teams.categories.update');
    Route::delete('teams/{team}/categories/{category}', [TeamTagController::class, 'destroyCategory'])->whereNumber('category')->name('teams.categories.destroy');
    Route::resource('teams', TeamController::class)->except(['create', 'edit']);
});

// An unknown address still gets the session, so its 404 page knows who is signed in (G33).
Route::fallback(fn () => abort(404));
