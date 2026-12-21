# 02. Features

Status labels are defined in [README.md](README.md). "Target" is the behaviour v1 should reach.

**Tally (after P2-05):** Done 7 · Partial 19 · UI mockup only 5 · Missing 2 · Dead code 3 · Removed 1 (37 rows, counted from the table; F22 and F23 moved from mockup to partial in P2-01 and P2-02)

## A. Account and security

| ID | Feature | Status | Current state in code | Target |
|---|---|---|---|---|
| F01 | Registration, login, logout | **Done** | Fortify with custom views (`FortifyServiceProvider`), `CreateNewUser`, login rate limit 5/min. Tested in `AuthenticationFlowsTest` | Keep |
| F02 | Password reset | **Done** | Request link, reset page and reset action all tested | Keep |
| F03 | Email verification | **Done** | Notice, resend and signed link are tested. Since P1-07 every app route uses `verified`, so unverified users are redirected to the notice (tested) | Keep | **Walkthrough fix (group 4):** the Resend button on the notice (and three other auth buttons) used the undefined class `gradient-button`, giving dark text on no background; the class is defined now.
| F04 | Password confirmation | **Partial** | Screen renders (tested). Nothing in the app asks for it yet | Require it before sensitive actions (2FA, delete account) |
| F05 | Two-factor authentication | **Partial** | Fortify 2FA enabled with `confirm` and `confirmPassword`. Columns exist, challenge view exists and renders (tested). **No UI to enable it, show the QR code or recovery codes** | Settings section: enable, confirm, recovery codes, disable |
| F06 | Passkeys | **Partial** | `Features::passkeys` on, `passkeys` table, routes under `/passkeys/*` and `/user/passkeys*`, 10/min limiter. No UI, no tests | Settings section to add, name and delete passkeys. Login button |
| F07 | Settings | **Partial** | `SettingsController` saves name, email, theme, email/push toggles. Defects: the layout hardcodes the dark theme, so `theme` has no effect. Push and theme inputs are duplicated in the view. No password change, avatar, timezone or language form. Changing email does not reset verification. Untested | Profile, password, security, appearance, notifications. All applied and tested | **Walkthrough fix (group 1):** the form posts as POST like the route (it sent PUT and got 405), toggles send 0 or 1 and a stray "on" is read as true, validation errors and a saved notice show on the page, and the duplicate push toggle is removed.

## B. Tasks

| ID | Feature | Status | Current state in code | Target |
|---|---|---|---|---|
| F08 | Task create / edit / delete | **Done** | `TaskController` + `TaskService`, `StoreTaskRequest`/`UpdateTaskRequest`, soft delete, `completed_at` set and cleared by status. Lifecycle test passes. **No permission checks beyond visibility** (see F31) | Keep, add policies |
| F09 | List, board, table views | **Partial** | `?view=list|board|table`. List buckets by due date, board has one column per status, table paginates. Index renders (tested empty). No drag-and-drop, no status change from the board, layouts untested. `tasks.create`/`edit`/`show` just re-render the list | Quick status change, drag between columns, tested layouts | **Walkthrough fix (group 2):** the list view closed the `taskPage()` root one `div` early, so the create, edit, delete and details dialogs and the floating button were outside the Alpine scope and did nothing. They are inside the root again.
| F10 | Search, filter, sort | **Partial** | Free text `q`, `status[]`, `priority[]`, `sort=due_desc`. `TaskService::listForUser` also supports category and assignee, but the controller does not pass them. Untested | Add project, category, assignee, label filters. Escape `LIKE` wildcards. Tests | **Walkthrough fix (group 3):** `/tasks` now shows the filter bar (search, status, priority, project) as a GET form; the query already applied them.
| F11 | Subtasks | **Partial** | `parent_task_id`, `parent()`/`subtasks()` relations, validated and loaded in `findForUser`. The dialogs carry the id only. No create-subtask UI, no progress roll-up | UI to add and nest subtasks, parent progress from children |
| F12 | Categories | **Partial** | Read-only: the task form lists them, seeded by `CategorySeeder`. Global, not per user or team. No CRUD | Decide scope (global vs team) and add management |
| F13 | Assignees | **Partial** | Many-to-many via `task_assignments`, set on create and `sync` on update. `assignableUsers()` limits choices to people sharing a team. Not validated server-side (see F31). Legacy `assignee_id` still exists (F36) | Validate that assignees are project/team members, notify them |
| F14 | Comments | **Done** | P2-05: post, reply, edit and delete on the task details dialog (`TaskCommentController`, `TaskCommentPolicy`, fragment `tasks.comments.index` loaded into the dialog, every action an `x-ability-button`). Viewers can comment (Q10), the author edits and deletes their own, owner and admin delete any comment on a project task, replies are one level deep, edited comments show "edited" with the time, archived projects and teams are read-only (Q27), a deleted author shows as "deleted user" (G9). Visibility scope on every route | Mentions and watcher alerts come with notifications (P2-11) |
| F15 | Checklists | **Partial** | Table, model, `Task::checklist()`. No endpoint or UI | Add, tick, reorder items. Feed `progress_percentage` |
| F16 | Labels | **Partial** | `Label` (team scoped) and seeder exist, but the `task_labels` pivot table has the wrong columns (see 05), so `Task::labels()` fails at query time. No UI | Fix the migration, then label CRUD and task tagging |
| F17 | Watchers | **Partial** | `task_watchers` table, model, seeder. `Task` and `User` have **no** watchers relation. No UI | Follow/unfollow, notify watchers |

## C. Teams and projects

| ID | Feature | Status | Current state in code | Target |
|---|---|---|---|---|
| F18 | Projects CRUD | **Partial** | Resource routes, `ProjectService` (unique slug, creator added as `owner` member), search and team/status filters. Create, update and delete permissions are tested (P1). Creating needs the team's `createProject` right. Status enum in DB: planning, active, on_hold, completed | Policies, tested update/delete, status and date fields in UI |
| F19 | Teams CRUD | **Partial** | Same shape as projects. Creator becomes `owner` member. Only create is tested. Any member can update or delete the team. Hard delete cascades to projects | Owner-only delete, tested, confirm cascade |
| F20 | Members and roles | **Partial** | P2-03: the team page lists every member with their role and has role change, remove, make owner and leave (`TeamMemberController`, `x-team.members`, every action an `x-ability-button`). People join through invitations (P2-04, F21): there is no direct add route. Project members still have no routes or UI (P2-01 and P2-02). The old remove-member dialog is unused | Project member screens (P2-02), invitations (P2-04) | **Walkthrough fix (group 4):** the flash is a dismissible notice at the top of every dashboard page and reads "is now a member / an admin / a viewer"; the owner row shows Owner in a disabled select. **P2-18 (G12):** the project page members list has role controls for the project owner and admin (set admin, member or viewer, or go back to the team role), an "overridden" label next to "from team", only team members qualify, and nobody is cut off below viewer.
| F21 | Invitations | **Done** | P2-04: invite form on the team page (ability button; admin role offered to the owner only), `TeamInvitationController`/`InvitationController`, `TeamInvitationMail` with the accept link, 7-day expiry, SHA-256 token hash with a unique index (D5), one pending invitation per email and team, no invite for an existing member. Accept page behind the link and a dashboard banner with accept and decline (`verified` middleware, account email must equal the invited email, Q7), single use, expired, revoked, declined and archived-team refusals, an existing higher role is never lowered. Resend (new hash, expiry reset, old link dead) and revoke for owner and admin (admins not for admin invitations), pending list with status. New columns `revoked_at`, `declined_at` | Keep. Not built: a separate invitations page for users with several invitations beyond the dashboard banner |
| F22 | Project workspace page | **Partial** | P2-01: `ProjectController::show` renders the real page: live top-level tasks the user can see, grouped by status (assignees, due date, priority, progress, subtask count), the G11 progress, members with their effective role ("from team" when inherited), the archived banner and archive/restore, and ability buttons for create, edit and delete with the existing task dialogs. The static `Route::view` and its alias are gone. Not built: board and drag and drop (P2-08). Project role overrides: P2-18 (F20), activity feed (F27) | Board (P2-08), project members screen, activity | **Walkthrough fix (group 3 and 4):** the projects list uses `ProgressService` (it read a count that was never loaded and showed 0%), the New task dialog preselects the project, and the top-bar Create Task follows `createTask` on a project page.
| F23 | Team workspace page | **Partial** | P2-02: `TeamController::show` renders the real page: projects from the visibility scope with status, archived badge, task counts and G11 progress, the team's G11 progress, the members list with roles and actions (P2-03), New project as an ability button, archived banner. The static `Route::view`, its alias and the unused `dashboard/team.blade.php` are gone. Invitations list and form: P2-04 (F21). Not built: team activity (F27) | Activity | **Walkthrough fix (group 3):** New project preselects the team, shows "Choose a team for the project." next to the field, keeps the typed input and reopens the dialog after a failed submit.

## D. Insight and navigation

| ID | Feature | Status | Current state in code | Target |
|---|---|---|---|---|
| F24 | Dashboard | **Partial** | Real per-user stats (total, completed, in progress, overdue, productivity), 7-day bars, 6-month SVG trend, recent tasks. Counts only tasks the user **owns**, so assigned and project tasks are excluded. The "+X%" trend is only the completion ratio. About 19 queries per load. Untested | Use `TaskService::queryForUser`, aggregate queries, real trend, tests | **Walkthrough fix (group 3):** the stats, recent tasks and both charts use `TaskService::queryForUser` (the same scope as `/tasks`), dates are formatted ("No due date" when empty), statuses use `TaskStatus::label()`, and a completed task without `completed_at` counts on its `updated_at` day. Calendar, Reports, Activity, Notifications and Search stay static mockups; only their two script errors were fixed.
| F25 | Calendar | **UI mockup only** | `Route::view`. `events` table/model exist, unused | Show task due dates and events, create events |
| F26 | Reports | **UI mockup only** | `Route::view`, fixed numbers | Completion, workload and overdue reports with filters | Group 3: the script error on this page is fixed, content unchanged.
| F27 | Activity log | **UI mockup only** | Page is static. `ActivityLog` is never written. Table requires `team_id` and `project_id`, so personal tasks cannot be logged | Observers write entries, page reads them |
| F28 | Notifications | **UI mockup only** | Page and navbar dropdown are static. Laravel `notifications` table exists. No Notification classes, jobs or mail beyond Fortify's | Database + mail notifications, unread badge, mark as read |
| F29 | Global search | **UI mockup only** | `Route::view`, no query handling. Only the task page has its own `q` filter | Search tasks, projects, teams the user can access | Group 3: the script error on this page is fixed, content unchanged.
| F30 | Archive / restore | **Partial** | P2-16: archive and restore buttons, archived banner and the counted hard-delete dialog on team and project cards and pages, and a real Trash page (`trash.index`) with `tasks.restore`. The old static mockup page `dashboard/archive` (fake data, no logic) is removed, together with its route `dashboard.archive`. The sidebar has a Trash link instead | A list of archived teams and projects is not built: archived items stay in the normal lists with an Archived badge |

## E. Platform

| ID | Feature | Status | Current state in code | Target |
|---|---|---|---|---|
| F31 | Authorization (policies) | **Done** | `TeamPolicy`, `ProjectPolicy`, `TaskPolicy` (P1-03) enforced on every existing route through controllers and Form Requests, with route binding through the visibility scope (404 for non-members, 403 for missing rights). Foreign ids are ownership-checked (P1-05). Matrices tested per role. Abilities for member management, invitations, archive and leave exist but their routes arrive in Phase 2 | Keep, extend with Phase 2 routes |
| F32 | REST API | **Missing** | Sanctum installed and its CSRF route registered, but `routes/api.php` does not exist | Out of v1 unless decided otherwise |
| F33 | Real-time | **Missing** | Reverb installed. `BROADCAST_CONNECTION=log`. No events or channels | Out of v1 |

## F. Dead code

| ID | Item | Status | Evidence | Action |
|---|---|---|---|---|
| F34 | Saved filters | **Dead code** | `saved_filters` table has only `id` and timestamps. Model is empty. Factory and seeder exist | Implement with the filter work (F10) or drop |
| F35 | Notification settings | **Dead code** | Same skeleton as F34. Overlaps `user_settings` toggles | Merge into `user_settings` or drop |
| F36 | Legacy `tasks.assignee_id` | **Removed** (P1-10) | Column and `Task::assignee()` remain. Requests never write it. The controller still eager-loads it | Migrate to `task_assignments`, then drop |
| F37 | Orphan views and routes | **Dead code** | `views/dashboard/team.blade.php`, `views/tasks/index.blade.php` are referenced nowhere. Alias routes `project-workspace.alias`, `team-workspace.alias` | Delete |
