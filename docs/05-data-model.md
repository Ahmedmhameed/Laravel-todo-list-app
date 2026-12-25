# 05. Data Model

42 migration files in `database/migrations` create and change the tables below (users, cache and jobs come from the Laravel skeleton). There are 18 models and 18 factories, plus seeders chained in `DatabaseSeeder`.

## Relationship overview

```
User ──< TeamMember >── Team ──< Project ──< Task >──< TaskAssignment >── User
 │                        │         │          │
 │                        │         └< ProjectMember >── User
 │                        ├< Invitation        ├< TaskComment (self-reference replies)
 │                        ├< Label             ├< Checklist
 │                        └< Event             ├< TaskWatcher
 │                                              └─ parent_task_id (self-reference)
 └─ UserSetting (1:1)       ActivityLog >─ User, Team, Project, Task
```

## Tables

**Usage:** Used = read or written by app code. Data only = seeded/modelled but no app feature. Unused = nothing touches it. Broken = schema prevents it from working.

| Table / Model | Key columns | Usage |
|---|---|---|
| `users` / `User` | name, email, password, 2FA columns, `email_verified_at`, `avatar_path` (G35, null for initials; the file is on the private disk, G38; a migration moves older uploads) | Used |
| `passkeys` | user_id, name, credential_id (unique), credential, last_used_at | Used (P3-01): added, listed and removed in Settings, and used to sign in |
| `notifications` | standard Laravel: `id` (uuid), `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, timestamps | Used (P2-11). Task notifications: `data` has `kind` (`task`), `task_id`, `title`, `message`; the row is written at once and the mail is queued (G58), unless the user turned email notifications off. Invitation notification (in-app only, for an existing account): `kind` (`invitation`), `team_id`, `message`. "Assignments cancelled" (in-app only) has no `kind` or `message`: `team_id`, `team_name`, `member_id`, `member_name`, `reason` (`left`, `removed`), `tasks` (`id` and `title` each). `task_watchers` is read for recipients (P2-12) |
| `jobs`, `failed_jobs` | standard Laravel | Used (G58): every email waits in `jobs` for the queue worker; one that still fails after three tries is kept in `failed_jobs`. The invitation and password reset jobs are encrypted |
| `categories` / `Category` | team_id, name (unique per team), description, color | Used (P2-07, G15): team scoped, seeded per team |
| `teams` / `Team` | name, slug (unique), owner_id, color, `is_personal`, `archived_at` (P1-15, set by `TeamService::archive`, not mass assignable) | Used. `is_personal` is set when a team is created with "Mark as personal team" and read by the team card's Primary badge |
| `team_members` / `TeamMember` | team_id, user_id, role enum(owner, admin, member, viewer), joined_at | Used: `Team::roleFor()` reads the role (`teams.owner_id` outranks it); written when a member joins, changes role, leaves or is removed |
| `projects` / `Project` | team_id, slug (unique), name, description, color, icon, status enum(planning, active, on_hold, completed), `start_date`, `due_date`, `completed_at`, created_by, `archived_at` | Used. `archived_at` is set by `ProjectService::archive`, not mass assignable (P1-15). `completed_at` is never set; `icon` is accepted by the project requests but no form sends it |
| `project_members` / `ProjectMember` | project_id, user_id, role enum(same four) | Used: `Project::roleFor()` lets this role override the team role of a team member (P2-18, G12) |
| `tasks` / `Task` | user_id, project_id?, category_id?, parent_task_id?, title, status enum, priority enum, dates, `progress_percentage`, `estimated_hours`, `completed_at`, soft deletes, `deleted_with_task_id` (marks a subtask soft-deleted by its parent, P1-12) | Used |
| `task_assignments` / `TaskAssignment` | task_id, user_id, assigned_by, assigned_at | Used through `Task::assignees()` |
| `task_comments` / `TaskComment` | task_id, user_id (null after the author is deleted, G9), parent_id, comment, edited_at | Used (P2-05, G13): comments and replies in the task dialog |
| `checklists` / `Checklist` | task_id, title, completed, order | Used (P2-06, G14): the checklist in the task dialog, counted on task lists |
| `labels` / `Label` | team_id, name, color | Used (P2-07): managed per team, tagged on tasks |
| `task_labels` / `TaskLabel` | task_id, label_id (unique pair) | Pivot, fixed in P1-09 (D1). Used by task tagging (P2-07) |
| `task_watchers` / `TaskWatcher` | task_id, user_id (unique pair, P2-12) | Used (P2-12, G21) through `Task::watchers()` and `Task::addWatcher()`. Rows are added for the creator and each assignee by `TaskService`, removed on leave or removal from the team (`TeamService`) and cascade with the task or user. Migration `make_task_watchers_unique_and_add_default_watchers` removed duplicate rows and added default watches to existing tasks |
| `events` / `Event` | team_id, project_id, created_by, title, description, start, end, all_day | Used (P2-13, G22). Both null is a personal event, `team_id` alone a team event, both a project event (`project_id` always with its team). `start` and `end` are stored as entered (UTC), an all day event runs from 00:00 to 23:59. `team_id` and `project_id` are nullable since P1-09 (D3). No migration was needed for P2-13 |
| `activity_logs` / `ActivityLog` | user_id, team_id, project_id, task_id?, action, properties json | Written by `ActivityRecorder` (P2-10): `action` like `task.status_changed`, `properties` a small array (title, name, from, to, member, email). `team_id` and `project_id` are nullable (D2), so personal tasks are logged. `user_id` is set null when the author is deleted (G9). Entries cascade away with a hard-deleted team, project or task; `description` is unused |
| `invitations` / `Invitation` | `id`, `team_id` (cascade), `email` (stored in lower case), `role` (string, default `member`, cast to `MemberRole`), `token` (SHA-256 hash, unique; the plain token is never stored), `expires_at` (nullable; set to seven days on sending and resending), `accepted_at`, `revoked_at`, `declined_at` (all nullable), `invited_by` (user; reassigned to the team owner when that user is deleted, G9), `created_at`, `updated_at` | Used (P2-04). Written by the invitation methods of `TeamService` when a team owner or admin sends one (only the owner can invite an admin, Q22), and when it is resent, revoked, accepted or declined. The mail is queued (G58) |
| `user_settings` / `UserSetting` | timezone (PHP identifier, default `UTC`), language, theme (`light`, `dark` or `system`; default `system`, G29), email/push toggles | Used by Settings. Timezone and theme are applied since P3-02 (`default_theme_to_system` changed the default from `light` and moved stored `light` rows). Language is ignored. `email_notifications` turns task mail off; `push_notifications` is saved but nothing sends push. A user may have no row: UTC and `system` then apply |
| `saved_filters` / `SavedFilter` | `id`, timestamps only | Dead (skeleton), kept for Q14 (implement later) |

`notification_settings` was dropped in P3-05 (`drop_notification_settings_table`).

**Times (G29):** every timestamp and `dateTime` column holds UTC. `tasks.due_date` is the exception (G30): a `date` column, a calendar day with no time or timezone. Migration `2026_12_22_160000` keeps the date part of the earlier stored value. All day events (`00:00` to `23:59`) and the `projects` date columns are calendar dates and are not converted.

## Known schema defects

D1 to D5 were fixed in Phase 1 (P1-09, migrations dated 2026-12-20). D7 was fixed in P3-04. D6 remains open. The table keeps the original description for history.

| # | Defect | Effect | Fix |
|---|---|---|---|
| D1 (fixed) | `task_labels` migration copies `labels` (team_id, name, color) instead of a pivot (task_id, label_id) | `Task::labels()` and `Label::tasks()` select non-existent columns. `TaskLabelSeeder` seeds the wrong table shape | New migration: replace with `task_id`, `label_id`, unique pair. Fix model, factory, seeder |
| D2 (fixed) | `activity_logs.team_id` and `project_id` are NOT NULL | Independent tasks (no project) cannot be logged | Make both nullable |
| D3 (fixed) | `events.project_id` is NOT NULL | Team-level events impossible | Make nullable |
| D4 (fixed) | Invitation roles (`reviewer`) differ from member roles (`viewer`) | Accepting an invite cannot map cleanly | Use one role enum for all three tables |
| D5 (fixed) | Invitation `token` is plain, not unique, no default expiry | Guessable lifetime, collisions | Hash token, unique index, set `expires_at` |
| D6 | Roles are DB `enum` columns (`invitations.role` is a string since P1-09) | Changing allowed values needs a migration per driver (PostgreSQL uses a check constraint) | Decide the DB (Q4) before adding roles. Consider a PHP enum on a string column |
| D7 (fixed) | Many FKs have no indexes beyond the foreign key itself. No index on `tasks.status`, `tasks.due_date` | Slower filters at scale | Indexes added in P3-04, listed under Indexes |

## Indexes

Primary keys are left out. "Added (P3-04)" comes from `add_indexes_for_foreign_keys_and_list_filters`; neither PostgreSQL nor SQLite indexes a foreign key by itself.

| Table | Added (P3-04) | Already there |
|---|---|---|
| `tasks` | `user_id`; `project_id`; `category_id`; `parent_task_id`; `status`; `due_date` | `deleted_with_task_id` |
| `task_assignments` | `task_id`; `user_id`; `assigned_by` | none |
| `task_comments` | `task_id`; `user_id`; `parent_id` | none |
| `task_watchers` | `user_id` | unique (`task_id`, `user_id`) |
| `task_labels` | `label_id` | unique (`task_id`, `label_id`) |
| `checklists` | `task_id` | none |
| `teams` | `owner_id` | unique `slug`; `archived_at` |
| `team_members` | `team_id`; `user_id` | none |
| `projects` | `team_id`; `created_by` | unique `slug` |
| `project_members` | `project_id`; `user_id` | none |
| `labels` | `team_id` | none |
| `categories` | none | unique (`team_id`, `name`) |
| `events` | `team_id`; `project_id`; `created_by` | none |
| `invitations` | `team_id`; `invited_by` | unique `token`; (`email`, `team_id`) |
| `activity_logs` | (`team_id`, `created_at`); `user_id`; `project_id`; `task_id` | none |
| `notifications` | (`notifiable_id`, `read_at`) | (`notifiable_type`, `notifiable_id`) |
| `user_settings` | `user_id` | none |
| `users` | none | unique `email` |
| `passkeys` | none | `user_id`; unique `credential_id` |

Not indexed: the other columns that lists filter or sort on (`tasks.priority`, `created_at`, `deleted_at`; `projects.status`; names and titles; `events.start` and `end`). The `LIKE` filters match anywhere in the text, so a plain index would not help them.

## Legacy `assignee_id` vs `task_assignments` (resolved in P1-10)

**Done:** the migration `drop_assignee_id_from_tasks_table` copied any legacy value into `task_assignments` (credited to the task creator, skipping existing pairs) and dropped the column. `Task::assignee()`, its fillable entry, the controller eager load and the view references are gone. The text below describes the problem as it was.

| | `tasks.assignee_id` | `task_assignments` |
|---|---|---|
| Cardinality | One user | Many users |
| Written by | Nothing (not requests, services, seeders or factories), so it is always NULL | `TaskService::assignUser`, `sync` in `update` |
| Read by | `Task::assignee()`, eager-loaded in `TaskController::index` | `Task::assignees()`, visibility scope, forms |
| Extra data | none | `assigned_by`, `assigned_at` |

**Problem:** two sources of truth. `Task::fillable` still lists `assignee_id`, so a request could write it if a field were added, and code that reads `assignee` would show a different person from `assignees`.

**Plan:** (1) in a migration, copy any non-null `assignee_id` into `task_assignments` (none expected), (2) remove `assignee()`, the eager load and the fillable entry, (3) drop the column, (4) update factory and seeders. Cardinality decision is in Q1.

## Cascade behaviour

**Today** (verified in the migrations at `05e9809`, except the User, Team and Project rows, which P1-14 and P1-15 changed). The **Target** column for Task is P1-12 (done).

| Parent deleted | Today | Target (P1-14, P1-15) |
|---|---|---|
| User | **Implemented (P1-14).** `tasks.user_id` and `teams.owner_id` are `RESTRICT` (migration `restrict_user_delete_on_tasks_and_teams`, outside a transaction on SQLite), so the database refuses to delete a user who still created a task or is the recorded owner of a team. `UserService::deleteAccount` clears the way first: blocked for a sole owner of a team with other members, tasks and projects created in team projects go to the team owner, independent tasks and their subtasks are deleted after a counted confirmation, assignments are removed, a team owned alone is archived and hard deleted (G3). G9: `task_comments.user_id` and `activity_logs.user_id` are nullable with `SET NULL`, so comments and log entries stay and show their author as "deleted user". `events.created_by` and `invitations.invited_by` of a team are reassigned to the team owner by the service (pending invitations stay pending), personal events, task watchers, settings, passkeys and memberships are deleted with the user (cascade) | Same |
| Team | **Implemented (P1-15).** Only an archived team can be deleted, by its owner, after confirming the exact task and subtask counts (trashed included). `TeamService::delete` removes all tasks of its projects first, then the team with projects, members, labels, events, invitations and activity logs (cascade) | Same |
| Project | **Implemented (P1-15).** `tasks.project_id` is `RESTRICT`, so the database refuses a delete while a task, trashed or not, still points at the project. `ProjectService::delete` deletes the tasks first (after the counted confirmation, archived project only), then the project. Members and events cascade | Same |
| Task | Soft deleted. Comments, checklists, assignments stay until force delete | Soft-deleting a parent soft-deletes its subtasks. Restoring the parent restores them together (Q20) |

Silent orphaning of tasks is gone: after a team or project delete no task is left with a NULL project (Q24). A legacy subtask that sits outside the project is counted and deleted with its parent.
