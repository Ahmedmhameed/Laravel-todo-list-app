# 05. Data Model

22 migrations create the tables below (users, cache and jobs come from the Laravel skeleton). There are 19 models and 19 factories, plus seeders chained in `DatabaseSeeder`.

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
| `users` / `User` | name, email, password, 2FA columns, `email_verified_at` | Used |
| `passkeys` | user_id, credential_id, credential, name | Used by Passkeys package, no app UI |
| `notifications` | standard Laravel | Unused |
| `categories` / `Category` | name (unique), description | Used (read only) |
| `teams` / `Team` | name, slug (unique), owner_id, color, `is_personal` | Used. `is_personal` is never set or read |
| `team_members` / `TeamMember` | team_id, user_id, role enum(owner, admin, member, viewer), joined_at | Written on create. Role never read. Model is not used for access, the pivot relation is |
| `projects` / `Project` | team_id, slug (unique), status enum(planning, active, on_hold, completed), dates, created_by, `archived_at` | Used. `archived_at`, `completed_at`, `icon` never set |
| `project_members` / `ProjectMember` | project_id, user_id, role enum(same four) | Used for visibility. Role never read |
| `tasks` / `Task` | user_id, project_id?, category_id?, parent_task_id?, title, status enum, priority enum, dates, `progress_percentage`, `estimated_hours`, `completed_at`, soft deletes, `deleted_with_task_id` (marks a subtask soft-deleted by its parent, P1-12) | Used |
| `task_assignments` / `TaskAssignment` | task_id, user_id, assigned_by, assigned_at | Used through `Task::assignees()` |
| `task_comments` / `TaskComment` | task_id, user_id, parent_id, comment, edited_at | Data only |
| `checklists` / `Checklist` | task_id, title, completed, order | Data only |
| `labels` / `Label` | team_id, name, color | Data only |
| `task_labels` / `TaskLabel` | task_id, label_id (unique pair) | Pivot, fixed in P1-09 (D1). No UI yet |
| `task_watchers` / `TaskWatcher` | task_id, user_id | Data only. No relation on `Task` or `User` |
| `events` / `Event` | team_id, project_id, created_by, title, start, end, all_day | Data only. `team_id` and `project_id` are nullable since P1-09 (D3) |
| `activity_logs` / `ActivityLog` | user_id, team_id, project_id, task_id?, action, properties json | Data only. Never written by app code. `team_id` and `project_id` are nullable since P1-09 (D2) |
| `invitations` / `Invitation` | team_id, email, role (string cast to `MemberRole`), token (SHA-256 hash, unique), expires_at, accepted_at, invited_by | Written only by an uncalled service method |
| `user_settings` / `UserSetting` | timezone, language, theme (default `light`), email/push toggles | Used by Settings. Timezone and language are ignored |
| `saved_filters` / `SavedFilter` | `id`, timestamps only | Dead (skeleton) |
| `notification_settings` / `NotificationSetting` | `id`, timestamps only | Dead (skeleton) |

## Known schema defects

D1 to D5 were fixed in Phase 1 (P1-09, migrations dated 2026-12-20). D6 and D7 remain open. The table keeps the original description for history.

| # | Defect | Effect | Fix |
|---|---|---|---|
| D1 (fixed) | `task_labels` migration copies `labels` (team_id, name, color) instead of a pivot (task_id, label_id) | `Task::labels()` and `Label::tasks()` select non-existent columns. `TaskLabelSeeder` seeds the wrong table shape | New migration: replace with `task_id`, `label_id`, unique pair. Fix model, factory, seeder |
| D2 (fixed) | `activity_logs.team_id` and `project_id` are NOT NULL | Independent tasks (no project) cannot be logged | Make both nullable |
| D3 (fixed) | `events.project_id` is NOT NULL | Team-level events impossible | Make nullable |
| D4 (fixed) | Invitation roles (`reviewer`) differ from member roles (`viewer`) | Accepting an invite cannot map cleanly | Use one role enum for all three tables |
| D5 (fixed) | Invitation `token` is plain, not unique, no default expiry | Guessable lifetime, collisions | Hash token, unique index, set `expires_at` |
| D6 | Roles are DB `enum` columns | Changing allowed values needs a migration per driver (PostgreSQL uses a check constraint) | Decide the DB (Q4) before adding roles. Consider a PHP enum on a string column |
| D7 | Many FKs have no indexes beyond the foreign key itself. No index on `tasks.status`, `tasks.due_date` | Slower filters at scale | Add composite indexes after Phase 2 |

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

**Today** (verified in the migrations at `05e9809`). The **Target** column is not implemented yet: it describes the state after P1-14 and P1-15 (Q20, Q23, Q24).

| Parent deleted | Today | Target (P1-14, P1-15) |
|---|---|---|
| User | Own tasks, teams, memberships, comments, assignments, settings, passkeys are removed (cascade) | Blocked while the user is the only owner of a team with other members. Tasks they created inside team projects are reassigned to the team owner. Their independent tasks are listed in the confirmation, then deleted. Their assignments are removed (Q23) |
| Team | Projects, members, labels, events, invitations, activity logs removed. **Tasks keep existing with `project_id = NULL`** (`nullOnDelete`), so a team delete turns its tasks into visible-to-creator independent tasks | Archive is the default and archived teams are read-only. A hard delete needs a confirmation that shows the number of tasks and subtasks. Tasks are never silently turned into independent tasks (Q24, Q27) |
| Project | Tasks keep existing with `project_id = NULL`. Members and events removed | Same as Team: archive first, counted confirmation, no silent orphaning |
| Task | Soft deleted. Comments, checklists, assignments stay until force delete | Soft-deleting a parent soft-deletes its subtasks. Restoring the parent restores them together (Q20) |

The silent orphaning of tasks in the Team and Project rows is the behaviour Q24 forbids.
