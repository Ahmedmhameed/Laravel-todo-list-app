# 06. Roadmap

Order follows the preliminary report (Security → Real features → Polish → Quality). Changes forced by dependencies found in the code are listed at the end.

**Effort:** S = under 0.5 day, M = 0.5 to 1.5 days, L = 2 to 4 days. Totals are rough solo estimates.
**Feature IDs** refer to [02-features.md](02-features.md). Open questions (Q#) are in [08](08-open-questions.md).

## Phase 1: Security and foundations (about 5 to 7 days). **Complete** (P1-01 to P1-10, 2026-12-20)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P1-01 | Decide Q1 to Q5 (assignee rights, DB, role inheritance, leave rules) | none | S | F31 |
| P1-02 | Pick one DB for dev, test and prod. Align `.env.example` | P1-01 (Q4) | S | |
| P1-03 | `TeamPolicy`, `ProjectPolicy`, `TaskPolicy` per [04](04-roles-and-permissions.md) | P1-01 | L | F31 |
| P1-04 | Enforce policies in controllers. Route model binding through the visibility scope | P1-03 | M | F31 |
| P1-05 | Ownership validation for `team_id`, `project_id`, `parent_task_id`, `assignee_ids` in Form Requests | P1-03 | M | F13, F18 |
| P1-06 | Guard project scope lookup (`project_id`, `project_slug`) with the visibility scope | P1-04 | S | F10 |
| P1-07 | Apply `verified` middleware to app routes | none | S | F03 |
| P1-08 | Policy tests for every role and an IDOR test per foreign id | P1-03 | L | F31 |
| P1-09 | Schema fixes D1 to D5: `task_labels`, nullable log/event FKs, one role enum, invitation token | P1-02 | M | F16, F21, F27 |
| P1-10 | Migrate legacy `assignee_id` into `task_assignments`, then drop it | P1-09 | S | F36 |

## Phase 2: Replace mockups with real features (about 3 to 4 weeks)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P2-01 | Project workspace: real tasks, members, progress | P1-04 | L | F22 |
| P2-02 | Team workspace: real projects and members | P1-04 | L | F23 |
| P2-03 | Member management routes (add, role change, remove, leave) | P1-03 | M | F20 |
| P2-04 | Invitations: send mail, accept page, expiry | P2-03, P1-09 | L | F21 |
| P2-05 | Task comments (post, edit, delete, reply) | P1-03 | M | F14 |
| P2-06 | Checklists with progress roll-up | P1-03 | M | F15 |
| P2-07 | Labels CRUD and task tagging | P1-09 | M | F16 |
| P2-08 | Quick status change and board drag-and-drop | P1-04 | M | F09 |
| P2-09 | Subtask UI | P1-05 | M | F11 |
| P2-10 | Activity log: observers write entries, page reads them | P1-09 | L | F27 |
| P2-11 | Notifications (database + mail), badge, mark as read | P2-05, P2-04 | L | F28, F17 |
| P2-12 | Watchers relation and follow/unfollow | P2-11 | S | F17 |
| P2-13 | Calendar from task due dates and events | P1-09 | L | F25 |
| P2-14 | Global search across tasks, projects, teams | P1-04 | M | F29 |
| P2-15 | Reports (completion, workload, overdue) | P2-14 optional | L | F26 |
| P2-16 | Archive and restore (tasks trash, project archive) | P1-04 | M | F30 |
| P2-17 | Dashboard on the visibility scope with aggregated queries | P1-04 | M | F24 |

## Phase 3: Polish (about 1 week)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P3-01 | Settings: password, 2FA enrollment and recovery codes, passkeys, avatar | P1-07 | L | F05, F06, F07 |
| P3-02 | Apply theme, timezone and language settings. Remove duplicated inputs | none | S | F07 |
| P3-03 | Redirect `/` to the dashboard for signed-in users. 403/404 pages. Empty states | P1-04 | S | |
| P3-04 | Indexes on `tasks.status`, `due_date` and common FKs. Escape `LIKE` | P2-17 | S | F10 |
| P3-05 | Remove dead code F34 to F37 (or implement saved filters) | P1-10 | S | F34 to F37 |
| P3-06 | Use `password.confirm` before sensitive actions | P3-01 | S | F04 |

## Phase 4: Quality and delivery (about 1 week, but start earlier)

| ID | Item | Depends on | Effort |
|---|---|---|---|
| P4-01 | PHPStan config (level 5 first) and clean baseline | none | M |
| P4-02 | GitHub Actions: Pest, Pint, PHPStan, `composer audit` | P4-01 | S |
| P4-03 | Feature tests for settings, dashboard, filters, layouts | P2 items | L |
| P4-04 | Real README: setup, env, seeding, demo user | P1-02 | S |
| P4-05 | Production config checklist (`APP_DEBUG`, mail, queue, cache) | P1-02 | S |
| P4-06 | Seeded demo data and screenshots | P2 | S |

## Order changes versus the report

| Change | Reason found in code |
|---|---|
| Decisions Q1 to Q5 come first (P1-01, P1-02) | Policies need the assignee and inheritance rules. The DB choice affects enum migrations (D6) |
| Policy tests move into Phase 1 (P1-08) | Report put tests in Phase 4. Authorization without tests would regress |
| Schema fixes (P1-09) move before comments, labels, activity, calendar | `task_labels` is broken and `activity_logs`/`events` require `project_id`, so those features cannot work first |
| `assignee_id` removal (P1-10) before assignee notifications | Two sources of truth would send notifications to the wrong person |
| PHPStan and CI (P4-01, P4-02) can start after P1-04 | They protect all later work. Doing them last wastes the benefit |
