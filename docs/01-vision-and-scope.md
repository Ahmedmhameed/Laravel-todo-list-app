# 01. Vision and Scope

## Product

Apex Task is a web task manager that works for one person and scales up to teams. A user can keep a private to-do list, or organize work into **teams → projects → tasks** with assignees, due dates, priorities and status. The UI follows the "Apex Task" dark design system (`DESIGN.md`).

## Audience

| Audience | Needs |
|---|---|
| Individual | Personal tasks without a project, quick capture, due dates, priorities, a dashboard of progress |
| Small group / team | Shared projects, assigning work, seeing who does what, a board view, deadlines on a calendar |
| Team owner / admin | Control membership and roles, invite people, archive or remove projects |

## Core use cases

1. Register, verify email, sign in (with optional 2FA or passkey).
2. Create, edit, complete and delete tasks. Browse them as list, board or table. Filter and search.
3. Create a team, create projects inside it, and add members with roles.
4. Assign one or more members to a task. Break a task into subtasks and checklist items.
5. Discuss a task through comments. Follow a task as a watcher.
6. See deadlines on a calendar and progress in reports.
7. Get notified about assignments, mentions and due dates.
8. Review the activity history of a project or team. Archive and restore work.

Today only use cases 1 (mostly), 2, 3 (without members) and 4 (assignees only) work. See [02-features.md](02-features.md).

## Out of scope for v1

| Item | Reason |
|---|---|
| Public REST API / mobile apps | Sanctum is installed but no API is designed. Revisit after v1 |
| Real-time updates (Reverb) | Installed, unused. Page reload is acceptable for v1 |
| AI assistant | No use case defined. `laravel/ai` was removed in P4-02 |
| File attachments | No table or storage design exists |
| Time tracking beyond `estimated_hours` | Not modelled |
| Recurring tasks, task dependencies | Not modelled |
| Billing, SSO, multi-tenant admin console | Not part of a student/small-team product |
| Localization / multiple languages | `user_settings.language` exists but nothing reads it |

Items in the table are candidates for a later release. Confirm them in [08-open-questions.md](08-open-questions.md).
