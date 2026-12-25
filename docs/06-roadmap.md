# 06. Roadmap

Order follows the preliminary report (Security → Real features → Polish → Quality). Changes forced by dependencies found in the code are listed at the end.

**Effort:** S = under 0.5 day, M = 0.5 to 1.5 days, L = 2 to 4 days. Totals are rough solo estimates.
**Feature IDs** refer to [02-features.md](02-features.md). Open questions (Q#) are in [08](08-open-questions.md).

## Phase 1: Security and foundations (about 5 to 7 days for P1-01 to P1-10, **complete** 2026-12-20; P1-11 to P1-17 added 2026-12-20 for Q18 to Q29, about 7 to 10 more days, **complete**)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P1-01 | **Done.** Decide Q1 to Q5 (assignee rights, DB, role inheritance, leave rules) | none | S | F31 |
| P1-02 | **Done.** Pick one DB for dev, test and prod. Align `.env.example` | P1-01 (Q4) | S | |
| P1-03 | **Done.** `TeamPolicy`, `ProjectPolicy`, `TaskPolicy` per [04](04-roles-and-permissions.md) | P1-01 | L | F31 |
| P1-04 | **Done.** Enforce policies in controllers. Route model binding through the visibility scope | P1-03 | M | F31 |
| P1-05 | **Done.** Ownership validation for `team_id`, `project_id`, `parent_task_id`, `assignee_ids` in Form Requests | P1-03 | M | F13, F18 |
| P1-06 | **Done.** Guard project scope lookup (`project_id`, `project_slug`) with the visibility scope | P1-04 | S | F10 |
| P1-07 | **Done.** Apply `verified` middleware to app routes | none | S | F03 |
| P1-08 | **Done.** Policy tests for every role and an IDOR test per foreign id | P1-03 | L | F31 |
| P1-09 | **Done.** Schema fixes D1 to D5: `task_labels`, nullable log/event FKs, one role enum, invitation token | P1-02 | M | F16, F21, F27 |
| P1-10 | **Done.** Migrate legacy `assignee_id` into `task_assignments`, then drop it | P1-09 | S | F36 |
| P1-11 | **Done.** Remove memberships and cancel assignments on leave or removal. Notify the task creator, tasks stay (Q18) | P1-03, P1-10; uses the existing `notifications` table (the inbox UI stays in P2-11) | M | F20, F13 |
| P1-12 | **Done.** Subtask project rule and soft-delete cascade for subtasks, restore together. Move-to-project rule and assignee warning data, including moves to no project (Q19, Q20, Q21, G6) | P1-05, P1-09 | M | F11, F08 |
| P1-13 | **Done.** Owner-only admin management and ownership transfer: admin handling in `TeamPolicy`, transfer makes the old owner an admin and leaves other owners as they are (Q22, G7) | P1-03 | M | F20, F31 |
| P1-14 | **Done.** Account deletion rules in `UserService::deleteAccount`: block sole owners with other members, reassign team-project tasks (and the projects the user created) to the team owner, list and delete independent tasks with a counted confirmation, remove assignments, archive and hard delete a team the user owns alone (G3), archived teams do not block. `tasks.user_id` and `teams.owner_id` are now `RESTRICT` (Q23, G3) | P1-11, P1-13, P1-15 | L | F07 |
| P1-15 | **Done.** Archive-first delete for teams and projects with counted confirmation (tasks and subtasks), read-only archive guard in the policies, `teams.archived_at`, and `tasks.project_id` no longer set to NULL on delete (Q24, Q27) | P1-03, P1-12 | L | F18, F19, F30 |
| P1-16 | **Done.** Email change re-verification in both `SettingsController` and the Fortify profile action (Q25) | P1-07 | S | F03, F07 |
| P1-17 | **Done.** Disabled controls with reasons in the UI, driven by the policies. Non-members still 404 (Q26) | P1-03, P1-13, P1-15 | M | F09, F22, F23 |

## Phase 2: Replace mockups with real features (about 3 to 4 weeks)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P2-01 | **Done.** Project workspace: real tasks grouped by status, members with effective roles, G11 progress, archived banner. Board and drag and drop stay in P2-08 | P1-04 | L | F22 |
| P2-02 | **Done.** Team workspace: real projects, members and G11 progress (subtasks, trashed tasks and archived projects are left out, a team without tasks shows 0%) | P1-04 | L | F23 |
| P2-03 | **Done.** Member management routes: role change, remove, leave and ownership transfer on the team page (Q5, Q18, Q22, Q29). **Add moved to P2-04**: people join through invitations (Q6), so there is no direct add route | P1-03, P1-11, P1-13 | M | F20 |
| P2-04 | **Done.** Invitations (also the only way to add a member, moved here from P2-03): send mail, accept page, expiry, resend (new token, reset expiry), admin revoke (Q28) | P2-03, P1-09 | L | F21 |
| P2-05 | **Done.** Task comments (post, edit, delete, reply) | P1-03 | M | F14 |
| P2-06 | **Done.** Checklists with progress roll-up (G14: items replace the manual progress field while they exist; project progress stays G11) | P1-03 | M | F15 |
| P2-07 | **Done.** Labels and categories per team (G15): management page, task tagging, filters | P1-09 | M | F16 |
| P2-08 | **Done.** Quick status change and board drag-and-drop (G16: status-and-progress rule, status only, stale cards refused) | P1-04 | M | F09 |
| P2-09 | **Done.** Subtask UI (G17: three levels, progress from direct subtasks first) | P1-05 | M | F11 |
| P2-10 | **Done.** Activity log: the services write entries, the page reads them (G18 trend card, G19) | P1-09 | L | F27 |
| P2-11 | **Done.** Notifications (database + mail), badge, mark as read (G20; mentions and reminders excluded, overdue banner instead) | P2-05, P2-04 | L | F28, F17 |
| P2-12 | **Done.** Watch and unwatch on the task details dialog, watcher list, creator and assignees watch by default (G21) | P2-11 | S | F17 |
| P2-13 | **Done.** Calendar: month and week views of task due dates and events, filter by team and project, event create, edit and delete (G22). Drag to change a date is deferred | P1-09 | L | F25 |
| P2-14 | **Done.** Global search across tasks, projects, teams and events | P1-04 | M | F29 |
| P2-15 | **Done.** Team reports: completed in the period, by status, overdue, open per assignee, project filter and CSV export (G25). Removes the reports mockup | P2-14 optional | L | F26 |
| P2-16 | **Done.** Task trash and restore with subtasks (Q20, G10) and the archive/restore screens. The archive rules themselves are P1-15. The static `/dashboard/archive` mockup is removed (the Trash page replaces it) | P1-12, P1-15 | M | F30 |
| P2-18 | **Done.** Project role overrides on the project page: set admin, member or viewer for a team member, remove the override (Q3, Q17, Q29, G12) | P2-01, P2-03 | M | F20 |
| P2-17 | **Done.** Dashboard on the visibility scope with aggregated queries. Overdue is defined by G26, shared with the reports (P2-15), and by G27 it also drives the task rows and the Tasks page group | P1-04 | M | F24 |

## Phase 3: Polish (about 1 week)

| ID | Item | Depends on | Effort | Features |
|---|---|---|---|---|
| P3-01 | Settings: password, 2FA enrollment and recovery codes, passkeys and account deletion, each asking for the current password (G31). Due dates become calendar dates (G30). **Done.** Passkey sign-in (G34, F06) **done**; avatar upload (G35, F40) **done**. Two-factor after a passkey (G37) **done**; signed-in-only avatars (G38) **done**. Avatars for the owner and team mates only (G39, replaces G38) **done** | P1-07 | L | F05, F06, F07 |
| P3-02 | **Done.** Apply theme and timezone settings (G29: dates shown and entered in the user's timezone, stored UTC; theme light, dark or system). Language is not covered. Remove duplicated inputs. Terms and Privacy pages (G28) | none | S | F07 |
| P3-03 | Redirect `/` to the dashboard for signed-in users. 403, 404, 419 and 500 pages and the return after sign-in (G33). Empty states. **Done** | P1-04 | S | |
| P3-04 | **Done.** Indexes on `tasks.status`, `due_date` and common FKs. Escape `LIKE` | P2-17 | S | F10 |
| P3-05 | **Done.** Removed F35 and F37 (F36 was done in P1-10): unlinked pages, orphan views, notification settings. Saved filters (F34) are kept for later (Q14) | P1-10 | S | F34 to F37 |
| P3-06 | Current password for owner actions (G33, `AskForCurrentPassword`) and a limit on wrong passwords (G32). **Done** | P3-01 | S | F04 |

## Phase 4: Quality and delivery (about 1 week, but start earlier)

| ID | Item | Depends on | Effort |
|---|---|---|---|
| P4-01 | **Done.** PHPStan level 5 over `app` and `tests`, no baseline | none | M |
| P4-02 | **Done.** Workflow: Pint, PHPStan, tests on SQLite and PostgreSQL, `composer audit` | P4-01 | S |
| P4-03 | **Done.** Every feature area already had a test of its main path, so none was added (see 07) | P2 items | L |
| P4-04 | **Done.** README: setup, tests, env variables, demo data | P1-02 | S |
| P4-05 | **Done.** [09-production-checklist.md](09-production-checklist.md) | P1-02 | S |
| P4-06 | **Done.** `DemoSeeder` (run by name, refuses in production) and five screenshots in `docs/screenshots/` | P2 | S |

## UI walkthrough fixes (2026-12-22)

| ID | Item | Commit |
|---|---|---|
| B1 | **Fixed** (G41). Saving a task from the edit dialog could remove it from its project: the project list held only projects the user created or was added to by name | `030d24b` |
| B7 | **Fixed.** Edit Team did nothing (`$parent` does not exist in Alpine). An emptied Slug field, which then caused a server error, keeps the current slug | `c2ff6b6` |
| G42 | **Done.** Access to a project and everything under it comes from current team and project memberships only | `a4043e6`, tests `53904b8` |
| G43 | **Done.** Activity of a team or project shows only to people who currently have access to it, the author included | `3805050`, tests `06ccdd9` and `2c3579b` |
| G44 | **Done.** Recovery codes at the top of the Security page, with Copy and Download | `a3c6fb9`, tests `3f820c5` |
| G44 | **Done.** Sidebar links to Calendar and Activity | `3e8cdc1`, tests `29a99a6` |
| G44 | **Done**, widths not yet checked in a browser. Below 768 px the sidebar opens from a menu button | `e22a69c`, tests `1350d39` |
| G44 | **Done**, clicks not yet checked in a browser. The board's status menu opens into its card and stays above the cards below | `a0cfc18`, tests `f50c765` |
| G45 | **Done**, clicks not yet checked in a browser. The list view's status menu opens above the rows below it, with the same position and row class as the board | `5a431f2`, tests `8387c4a` |
| G45 | **Done**, scrolling not yet checked in a browser. Calendar and report content scrolls inside its own container below 768 px; the Tasks table already did | `6df320d`, tests `d78dda8` and `d1f011c` |
| G46 | **Done**, not yet checked in a browser. An open status menu closes on an outside click, Escape, a chosen option, its button and its row scrolling out of view | `c1fd01d`, tests `a4e5281` |
| G46 | **Done**, not yet checked in a browser. The status menu opens upward when there is no room below, and the + button sits under it | `cf9b256`, tests `9c6c43f` and `17c436f` |
| G47 | **Done**, not yet checked in a browser. Removing the last assignee saves; a refused or failed save says nothing changed | `67818ea`, tests `6b4f8da` |
| G47 | **Done**, not yet checked in a browser. The subtask title takes its own row, at least 200 px, below 768 px | `42fcfde`, tests `2f3a9af` |
| G46 | **Done**, not yet checked in a browser. Fixes a short-screen regression: the menu closed itself or opened out of view | `5f63fa9`, tests `b82ad0a` |
| G47 | **Done**, not yet checked in a browser. The register page declared `bars` twice, so the shared script did not run; the empty password meter showed "Medium" | `ddbe824`, tests `1ca5d10` |
| G47 | **Done**. The permission check runs before validation and the password | `e3259c8`, `2b63483`, `04633ba`, tests `2ed24e5`, `e9a37e3`, `f3b0dff` and `b93b63c` |
| G48 | **Done**. Creating a task, project, event, team label or category checks the right in the team or project before validating the form | `84b505c`, `6c09eb5`, tests `fc54b33`, `208b028` and `c6d4272` |
| G49 | **Done**, not yet checked in a browser. The Primary badge marks only your own personal team | `8d2d1d6`, tests `1a6b44e` |
| G49 | **Done**, not yet checked in a browser. One initials helper for cards and workspaces | `01b09f0`, tests `da8674a` |
| G49 | **Done**, not yet checked in a browser. The team card's gear opens Edit Team, and is left out without the right | `9d3a48f`, tests `05e6dbc` |
| G49 | **Done**, not yet checked in a browser. Create Project has no icon control or public switch; the accent colour shows on the card and header | `4ae119e`, tests `43d53f6` |
| G49 | **Done**, not yet checked in a browser. A task created from a project workspace stays there | `80fe103`, tests `1500be5` |
| G49 | **Done**, not yet checked in a browser. The project workspace has an Edit control | `1500eaa`, tests `ed679c0` |
| G50 | **Done**, not yet checked in a browser. The project form's deadline is saved as the due date and shown on the project list | `3406d6d`, tests `12bf004` |
| G51 | **Done**, not yet checked in a browser. A project saved from its workspace stays there, with errors in the dialog | `c063e18`, tests `d7f774e` |
| G51 | **Done**, not yet checked in a browser. A task edited inside a workspace stays there, with errors in the dialog | `71b1353`, tests `8bec924` |
| G51 | **Done**, not yet checked in a browser. The team header tile uses the team's colour as CSS, with a fallback | `79080d4` (tests in the same commit) |
| G52 | **Done**, not yet checked in a browser. Notifications about things the user can no longer see are hidden, and opening one leads back to the list | `54f6105`, `fb2ff66`, tests `85268d8` and `2756914` |
| G52 | **Done**, not yet checked in a browser. One date format and one time format in every view, and the task status by its label | `1d4f401`, tests `dc5f1ef`, `0b92c4c` and `a8896a8` |
| G53 | **Done**, not yet checked in a browser. The auth footer shows the current year | `ca3c605`, tests `dc68af9` |
| G53 | **Done**, not yet checked in a browser. The reset page circles sit softly behind the content | `c578d5c`, tests `9fbf82d` and `8aa4ae2` |
| G53 | **Done**, not yet checked in a browser. Icon names are hidden until the icon font loads | `0375e7c`, tests `6e97726` |
| G53 | **Done**, not yet checked in a browser. The background shapes no longer widen the auth pages | `e58d4a6`, tests `e4fecd5` |
| G53 | **Done**, not yet checked in a browser. The bell menu has a solid background | `8cf2f05`, tests `bbc2272` |
| G53 | **Done**, not yet checked in a browser. Toasts sit at the bottom, clear of headings and buttons | `94ab7c3`, `4bf3c65`, tests `b9e8bb3` |
| G54 | **Done**, not yet checked in a browser. The activity log names fields in plain words; stored rows are unchanged | `f94cd9e`, `35756ee`, tests `e83ca3c`, `8c95a79` |
| G55 | **Done**, not yet checked in a browser. Connected labels | `91279e9`, tests `505e111` |
| G55 | **Done**, not yet checked in a browser. Named icon-only buttons | `8e65ce1`, `f61f601`, tests `d5aff9b` |
| G55 | **Done**, not yet checked in a browser. Dialogs have a role and a name, hold the focus and give it back | `2cf60ac`, tests `aee3eb3`, `ed9181c` |
| G55 | **Done**, not yet checked in a browser. A task opens from the keyboard | `a8aa412`, tests `f31cae9` |
| G55 | **Done**, not yet checked in a browser. Status menus report their open state | `0ad0225`, tests `e333982` |
| G56 | **Done**. The due date test sets its start date, and tests that check dates, rates or order pin the clock | tests `adc40d5`, `12fd317` |
| G56 | **Done**, not yet checked in a browser. The "+" of a board column opens Create Task with that status selected | `8a004cc`, tests `7eb6b3a` |
| G57 | **Done**, not yet checked in a browser. A task created from a board column's "+" returns to the board; the button already sat in the column header, now tested | `cbd7d9d`, tests `8bb67c0`, `e6c1e3d`, docs `c92fad0` |
| QA F1 | **Done**, not yet checked in a browser. The list's completion checkbox is disabled, with the reason, when the status cannot be changed | `8c51867`, tests `68fdaf4` |
| QA F2 | **Done**, not yet checked in a browser. A status chosen in the list menu returns to the list with the message; row, groups and counts are right | `c55de93`, tests `f77532a` |
| QA F3 | **Done**, not yet checked in a browser. A refused ownership transfer is shown beside its form, and the page opens there | `e701a78`, tests `dd499f6` |
| QA F4 | **Done**, not yet checked in a browser. The register password meter rates length, character mix and common passwords | `5dfe25a`, tests `76a9da0` |
| QA F5 | **Done**, not yet checked in a browser. No sideways scroll at 390 px on Settings and Projects (not measured in a browser) | `458f07d`, tests `bc9ca2f` |
| QA F6 | **Done**, not yet checked in a browser. A completed card's date stops being red as soon as its status changes | `d0a32f3`, tests `5be80ec` |
| QA A | **Done**, not yet checked in a browser. Task dialog at 390 px: Edit and Delete show icons only, so the title has room | `95a48a4`, tests `c8d6852` |
| QA B | **Done**, not yet checked in a browser. The Forgot password spinner shows only while the form is being sent | `5d5e44c`, tests `b88fbe6` |
| QA C | **Done**, not yet checked in a browser. A completed row is not see-through while its status menu is open | `e06858a`, tests `b378fc4` |
| QA D | **Done**, not yet checked in a browser. The Tasks table can be scrolled clear of the floating "+" | `0868586`, tests `10d00c7` |
| G58 | **Done**, not yet checked in a browser. Every email is queued (`tries = 3`, 60 s apart), `failed_jobs` keeps what still fails, "Invitation queued."; production needs a worker (also fixes the browser run of 2026-12-24: invitation mail sent in the request) | `7d9ff08`, tests `e852c86`, `3bb1fe3`, `7e72cbe`, docs `92524f6`, `26a435c` |
| G59 | **Done**, not yet checked in a browser. Task dialog Delete follows `TaskPolicy::delete` | `f155752`, tests `5c9676b` |
| G59 | **Done**, not yet checked in a browser. The delete confirmation opens above the task dialog; Escape closes only it | `8d06dfb`, tests `46b2459` |
| G59 | **Done**, not yet checked in a browser. Below 480 px the dialog header buttons stack under the project name (QA A alone left an overlap at 390 px) | `ea88b5c` |

The walkthrough's other findings are not scheduled yet.

## Later

Recorded so it is not forgotten. **Not started.**

| ID | Item | Features |
|---|---|---|
| L-01 | Support: a way for users to ask for help (G28). No code, route or link yet | F38 |
| L-02 | (QA E) The sign-in page's side picture (an external image) shows "Sign up with Google / SSO" buttons that the form does not have (G33 removed social sign-in). **Decision needed:** which picture replaces it (one kept in the project, or none) | F01 |
| L-03 | (QA F) A success message can cover "Go to Workspace" (Projects) or "Open Workspace" (Teams) until it closes, against G53's "a toast does not cover a page's heading or buttons". It closes by itself after 6 seconds. Any fixed position can cover some button. **Decision needed:** put the message in the page flow (and where), or keep it fixed and accept the cover | F41 |

## Order changes versus the report

| Change | Reason found in code |
|---|---|
| Decisions Q1 to Q5 come first (P1-01, P1-02) | Policies need the assignee and inheritance rules. The DB choice affects enum migrations (D6) |
| Policy tests move into Phase 1 (P1-08) | Report put tests in Phase 4. Authorization without tests would regress |
| Schema fixes (P1-09) move before comments, labels, activity, calendar | `task_labels` is broken and `activity_logs`/`events` require `project_id`, so those features cannot work first |
| P1-11 to P1-17 come before Phase 2 (Q18 to Q29) | Phase 2 builds member management, invitations, delete and archive screens. Building them on today's behaviour (hard delete that orphans tasks, admins editing admins, assignments surviving removal, no read-only archive) would mean reworking each screen and risks losing data, so the rules are fixed in the policies and services first |
| `assignee_id` removal (P1-10) before assignee notifications | Two sources of truth would send notifications to the wrong person |
| PHPStan and CI (P4-01, P4-02) can start after P1-04 | They protect all later work. Doing them last wastes the benefit |
