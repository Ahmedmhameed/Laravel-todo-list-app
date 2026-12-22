# 03. Architecture

## Stack

| Layer | Technology |
|---|---|
| Runtime | PHP 8.4, Laravel 13 |
| Auth | Laravel Fortify 1.x (sessions), Passkeys, 2FA |
| Frontend | Blade, Alpine.js (+ collapse), Tailwind CSS 4, Vite 8 |
| Tests | Pest 4 / PHPUnit 12 (test classes use PHPUnit style) |
| Tooling | Pint, PHPStan 2 with Larastan (level 5), GitHub Actions, Boost, Pail |
| Installed but unused | `laravel/reverb`, `laravel/sanctum`, `pusher/pusher-php-server` |
| Database | SQLite by default in `.env.example`, PostgreSQL in the working `.env`. Tests use in-memory SQLite |
| Queue / cache / session | `database` drivers |

## Layers

```
routes/web.php
   │  (auth middleware only)
Controllers  ── Form Requests (validation, authorize() = "is logged in")
   │
Services (TaskService, ProjectService, TeamService)
   │  queryForUser() = visibility scope
Eloquent models ── enums (TaskStatus, TaskPriority)
   │
Blade views ── components: ui/*, dialog/*, task/*, project/*, team/*, navigation/*, dashboard/*
```

| Layer | Notes |
|---|---|
| Routes | Three groups: `/` (login view), `/dashboard/*` (named `dashboard.*`), and resource routes `tasks`, `projects`, `teams`. Nine dashboard pages are `Route::view` |
| Controllers | `TaskController` is thorough (scope, filters, three layouts). `Project`/`Team` controllers are thin. `DashboardController` and `SettingsController` run queries inline and have no type hints |
| Services | Own the queries and mutations. Slug generation lives in `ProjectService`/`TeamService` |
| Form Requests | Six classes. Validate shape and `exists`, not ownership |
| Views | One `layouts/dashboard` shell. Create/edit/delete are Alpine-driven modal dialogs that post to the resource routes |
| Providers | `AppServiceProvider` is empty. `FortifyServiceProvider` registers views and rate limiters |

## Data flow (example: edit a task)

1. User clicks edit in `dashboard/tasks.blade.php`. Alpine fills `editTask` and opens `dialog/task/edit`.
2. The form `PUT /tasks/{id}` goes to `UpdateTaskRequest` (login check, field rules).
3. `TaskController::update` calls `TaskService::findForUser` (visibility scope, 404 otherwise).
4. `TaskService::update` sets or clears `completed_at`, then saves.
5. Assignees are `sync`ed. Redirect to `tasks.index` with a flash message.

## Authorization: before Phase 1 (historical)

The list below is the state at commit `36506e7`. Phase 1 (P1-03 to P1-07) fixed it, see "Authorization: now (after Phase 1)" at the end of this section.

| Mechanism | Where | Effect |
|---|---|---|
| `auth` middleware | all app routes | Must be logged in |
| `queryForUser()` | Task, Project, Team services | A user can only **load** records they own, are assigned to, or belong to |
| `canBeManagedBy()` | `Task`, used in `tasks.blade.php` | Hides buttons only. Not checked on `update` or `destroy` |
| Role columns | `team_members.role`, `project_members.role` | Stored, never read |

**Consequences (verified in code)**

- Anyone who can see a task can update or delete it (assignee, any project member, regardless of role).
- Any team member can edit or delete the team. Any project viewer can edit or delete the project.
- `StoreProjectRequest` only checks that `team_id` exists, so any user can create a project in any team.
- `project_id`, `parent_task_id` and `assignee_ids` are validated with `exists` only, so a user can attach tasks to projects they are not in or assign arbitrary users.
- `resolveProjectScope()` calls `Project::findOrFail` with no access check on `project_id` / `project_slug`. It reveals which projects exist and, through the filter, nothing else. The task query itself is still scoped.
- `DashboardController` counts only owned tasks.

## Authorization: now (after Phase 1)

| Mechanism | Where |
|---|---|
| `auth` + `verified` middleware | all app routes |
| Route model binding through `queryForUser()` | `Task`, `Project`, `Team` `resolveRouteBinding`. Records the user cannot see answer 404 |
| Policies | `TeamPolicy`, `ProjectPolicy`, `TaskPolicy`, called by controllers and Form Requests. Missing rights answer 403 |
| Effective role | `Team::roleFor()`, `Project::roleFor()` (project role overrides team role, team role is the default) |
| Foreign ids | `ValidatesTaskRelations` and the project requests check `team_id`, `project_id`, `parent_task_id`, `assignee_ids` |
| Assignees | May change status and progress only. Other fields are dropped server-side |

**Role cache.** `Team::roleFor()` and `Project::roleFor()` remember the roles they resolved on that model instance, so repeated policy checks do not query again. The cache is per instance and never shared. Call `Team::forgetRoleCache()` (or `refresh()`, which calls it) whenever membership or ownership changed on an instance that is checked again afterwards: `TeamService` calls it after `addMember`, `updateMemberRole`, `transferOwnership` and after a member is removed or leaves. Code that changes `team_members` or `teams.owner_id` outside the service must call it too. Projects clear their own cache in `refresh()`. A new request starts with an empty cache.

Remaining: routes for member management, invitations, archive and leave (their policy abilities exist and are tested).

## Authorization: target (original plan)

1. One Policy per aggregate (`TeamPolicy`, `ProjectPolicy`, `TaskPolicy`) driven by role, see [04](04-roles-and-permissions.md).
2. Controllers call `$this->authorize()`. Form Requests check ownership of foreign ids (`Rule::exists` with a scope, or `authorize()`).
3. Route model binding replaces `int $id` plus `findForUser`. Binding resolves through the visibility scope so non-members still get 404.
4. Role changes and ownership transfer are service methods with guards (last owner cannot leave or be demoted).
5. Tests per policy ability and per role, plus an IDOR test for every foreign id.

## Cross-cutting gaps

| Gap | Impact |
|---|---|
| No `verified` middleware | Unverified accounts use the app |
| Events, jobs, notifications absent | No activity log, no notifications, no mail |
| Dashboard aggregates in a loop | About 19 queries per request |
| `APP_DEBUG=true` in local `.env` | Must be false outside local |
