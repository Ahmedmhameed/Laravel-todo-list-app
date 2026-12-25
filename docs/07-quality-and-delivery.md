# 07. Quality and Delivery

## Test coverage

`php artisan test` → 2280 passed, 10672 assertions on PostgreSQL; on SQLite 2279 passed, 10670 assertions and 1 skipped, the PostgreSQL migration case (about 155 to 210 s on SQLite, about 265 to 310 s on PostgreSQL, with other runs beside them). After G58 and G59 (`ea88b5c`, 2026-12-25) the Actions run was green on all five jobs: Pint, PHPStan, Composer audit, SQLite and PostgreSQL. Before G58 and G59 the totals were 2251 and 2250. The head `c5d734d` (the `docs/05` corrections) has the same totals, and its Actions run 51829080285 was green on all five jobs (2278 and 2277 tests then). After G60 (`8deff64`) the Actions run 51844329009 was green on all five jobs. Default categories are opt-in for tests: `TeamService::create` seeds the five defaults (G15) and `Team::factory()->withDefaultCategories()` does the same, while a plain `Team::factory()` creates none. Before this change, the same run took 127 s on SQLite and 263 s on PostgreSQL. History: 2219 after G56, 2215 after G54 and G55, 2171 after G52 and G53, 2136 after G50 and G51, 2117 after G48 and G49, 2056 after G47, 2016 after G46, 2008 after G45, 1999 after G44, 1966 after G43, 1960 after G42, 1950 after G41, 1928 after G40, 1924 after G39, 1912 after G37 and G38, 1891 after G34 to G36, 1864 after the chart fix, 1861 after Phase 4, 1848 after P3-06, 1784 after the error pages, 1766 after G32, 1751 after the sign-in page cleanup, 1742 after P3-01, 1701 after the register page cleanup, 1688 after G30, 1685 after P3-02, 1654 after G28, 1647 after P3-05, 1637 after G27, 1631 after P3-04, 1565 after G26, 1556 after P2-15, 1526 after P2-14, 1493 after G23 and G24, 1489 after P2-13, 1431 after P2-12, 1399 after P2-11, 1366 after P2-10, 1330 after P2-17, 1318 after P2-09, 1287 after P2-08, 1258 after the test-speed change, 1256 after P2-07, 1215 after P2-06, 1171 after P2-05, 1118 after P2-18, 1077 after P2-04, 1008 after walkthrough group 4, 966 after group 3, 927 after group 2, 923 after group 1, 903 after P2-01, 810 after P2-03, 827 after the progress service, 857 after P2-02, 724 after P2-16, 789 after P2-03 part 1. 398 after P1-15, 445 after P1-14, 453 after the G9 fix, 461 after P1-16, 630 after P1-17. History: 217 after P1-10, 229 after P1-11, 244 after its last-owner fix, 270 after P1-12, 304 after P1-13.

| File | Tests | Covers |
|---|---|---|
| `AuthenticationFlowsTest` | 15 | Login, register, logout, reset, verification, confirm password, 2FA screen |
| `TaskManagerTest` | 2 | Task create/update/complete/delete, team + project creation |
| `CalendarTest` | 60 | P2-13, G22, G23: month and week ranges, multi-day events, visibility per role, personal events, team and project filters, create, edit and delete per role, project override, demoted creator, archived read-only, 404, controls and reasons |
| `DatabaseIndexesTest` | 36 | P3-04: each added index exists, no foreign key is left without one, rollback and rerun keep the rows |
| `LikeEscapingTest` | 23 | P3-04: `%`, `_`, the escape character and backslash are literal in the task, project and team filters, case ignored, one helper only |
| `OwnerActionPasswordTest` | 64 | P3-06, G33: transfer, team and project delete and email change per role, with, without and with a wrong password (403 first for those not allowed, G47), password fields |
| `ErrorPagesTest` | 18 | P3-03, G33: 404, 403, 419 and 500 pages without a stack trace, return after sign-in, outside URLs ignored, `/` redirect |
| `PasswordRateLimitTest` | 15 | G32: sixth try refused with a wait time, works after it, other users and IPs unaffected |
| `SignInPageTest` | 13 | No social buttons on the sign-in page, no invented claims, no number of days |
| `SecuritySettingsTest` | 32 | P3-01, G31: password and 2FA per role, wrong or missing password, recovery codes once, only your own, sign-in challenge, flash; G44: the panel's place, Copy and Download |
| `PasskeyTest` | 6 | P3-01: add with a software authenticator, list, remove with the password, never another user's |
| `AccountDeletionScreenTest` | 9 | P3-01, G31: password, G24 handover, last owner refused, stale counts, legal pages |
| `RegisterPageTest` | 13 | No invented claims or social buttons |
| `DueDateTest` | 7 | G30: same day in Gaza and UTC, overdue for both, date-only input, the migration keeps the date and every row |
| `TimezoneTest` | 18 | G29: event times stored as UTC, round trip between Gaza and New York, comments, activity, notifications, chart and report ranges, invalid timezone, own settings only |
| `ThemeTest` | 9 | G29: class on `<html>` per choice, system script before the styles, default and data change |
| `LegalPagesTest` | 14 | G28: public draft pages, linked from the sign-in pages, no dead or support link, statements on passkeys, avatars and deletion |
| `PasskeyTwoFactorTest` | 11 | G37: the code after a passkey sign-in, none without two-factor, wrong and recovery codes, asked every time, remember and intended page kept |
| `SmallScreenLayoutTest` | 18 | G44: menu button, sidebar hidden below 768 px and how it closes, full-width main on 14 pages, Create Task and task-row classes |
| `NavigationLinksTest` | 7 | G44: Calendar and Activity links per role, the open page marked, none when signed out |
| `BoardStatusMenuTest` | 2 | G44: the board menu's positioning, and the open card lifted and scrolled into view |
| `ListStatusMenuTest` | 4 | G45: four tasks in one group, the row raised while its menu is open, the same menu position as the board, controls kept together |
| `StatusMenuCloseTest` | 4 | G46: the close handlers in both views, and the component's closing and scrolling rules run in Node |
| `StatusMenuPlacementTest` | 4 | G46: the upward rule in both views, the + button's level, and the placement rule run in Node |
| `WideContentTest` | 5 | G45: calendar (month and week), report tables and tasks table each in a sideways scroll container, nothing on the page that would widen it |
| `ActivityMembershipTest` | 6 | G43: former members see no entry of the project, its tasks or the team, their own included; moved tasks; current members, owner and admin keep theirs |
| `CreatorMembershipTest` | 10 | G42: roles come from memberships, former members get 404 and are refused, search and avatars, the team owner keeps full rights |
| `UnassignSaveTest` | 6 | G47: the edit form submits an empty assignee list, the last assignee is removed, a refused or failed save keeps it and says so |
| `SubtaskTitleWidthTest` | 1 | G47: the subtask title's small-screen classes |
| `StatusMenuShortScreenTest` | 2 | G46: on a 580 px screen the menu flips before it scrolls, and opens against the window when its box is too small (run in Node) |
| `RegisterScriptTest` | 3 | G47: one `bars` declaration, the page's scripts parse together, the empty meter shows no rating |
| `ChecksOrderTest` | 15 | G47: team delete, project delete and transfer answer 403 or 404 before asking for the password |
| `ChecksOrderFormsTest` | 13 | G47: the same order for roles, invitations, event edits and passkey removal |
| `CreateOrderTest` | 28 | G48: each create route answers 403 or 404 before validating, 422 for someone who may create; a form naming no team or project is left to validation |
| `TaskCreateRefusedTest` | 3 | G48: a task in a project you only view, or an archived one, is 403 whether the form is empty or complete |
| `PrimaryBadgeTest` | 1 | G49: the Primary badge is on your own personal team only |
| `InitialsTest` | 7 | G49: initials from the first two words, on the team card and both workspaces |
| `TeamGearTest` | 4 | G49: owners and admins get a gear that opens Edit Team; members and viewers get none |
| `CreateProjectDialogTest` | 10 | G49: no icon control or public switch; the accent colour on the card and header |
| `WorkspaceTaskCreateTest` | 3 | G49: a task made from a workspace stays there with "Task created." |
| `WorkspaceEditTest` | 5 | G49: the workspace Edit control per role, its own dialog scope, none when archived |
| `ProjectDeadlineTest` | 3 | G50: the deadline is saved on create and edit, and shows on the list and workspace |
| `WorkspaceSaveTest` | 4 | G51: a project saved from its workspace stays there, errors reopen the dialog, a list save stays on the list |
| `WorkspaceTaskSaveTest` | 4 | G51: the same for a task edited inside a workspace |
| `TeamHeaderColorTest` | 8 | G51: the header tile's colour, theme name, hex or fallback |
| `NotificationAccessTest` | 6 | G52: after removal the bell and page list nothing about the team, rows are kept, opening one leads back to the list, a pending invitation stays |
| `DateFormatTest` | 10 | G52: one date format on every page, the status label, times in the user's timezone, no view formats dates itself |
| `AuthFooterYearTest` | 5 | G53: the current year in the auth footers |
| `ResetDecorationTest` | 1 | G53: the reset page circles are stacked behind the content and soft |
| `IconFontFallbackTest` | 3 | G53: the rule and script that hide icon names until the font loads (markup only) |
| `AuthOverflowTest` | 7 | G53: shapes past an edge or wider than 390 px sit in a clipping box (markup only, no layout) |
| `BellMenuBackgroundTest` | 1 | G53: the bell menu's solid background |
| `ToastPositionTest` | 2 | G53: toasts fixed at the bottom |
| `ActivityWordingTest` | 5 | G54: plain field names in the activity log; stored values unchanged |
| `FieldLabelTest` | 8 | G55: every label leads to one field |
| `IconButtonNameTest` | 12 | G55: icon-only buttons are named |
| `DialogMarkupTest` | 7 | G55: dialog role, modal flag and name |
| `DialogFocusTest` | 5 | G55: focus in, trap and return (script run in Node) |
| `TaskKeyboardTest` | 4 | G55: a task opens with Enter |
| `StatusMenuStateTest` | 3 | G55: the status button reports its menu |
| `BoardAddButtonTest` | 5 | G56: the board column "+" opens Create Task with that status; G57: it sits in the column header |
| `BoardAddReturnTest` | 7 | G57: back to the board after a column's "+", otherwise the list (origin script run in Node) |
| `CompletionCheckboxTest` | 5 | The list checkbox disabled with the reason, and 403 by hand |
| `ListStatusReturnTest` | 3 | The list status menu returns to the list; the board's stays in place (script run in Node) |
| `TransferErrorTest` | 2 | A refused ownership transfer beside its form |
| `PasswordMeterTest` | 3 | The register meter: common, strong and empty (needs `node`) |
| `NarrowScreenScrollTest` | 2 | Settings tabs and Projects markup for narrow screens; widths are checked by hand |
| `BoardCompletedDateTest` | 4 | No red date on a completed card, at once after a change (script run in Node) |
| `TaskDialogHeaderTest` | 4 | Icon-only Edit and Delete below 768 px, names kept; G59: buttons stack under the project name below 480 px; G60: Edit and Delete share a text size and weight, disabled too |
| `TaskDialogDeleteTest` | 13 | G59: Delete enabled or disabled with its reason per role, 404 and 403, confirmation above the task dialog, focus, Escape (handlers run in Node) |
| `QueuedMailTest` | 13 | G58: every email queued, three tries 60 s apart, `failed_jobs`, encrypted token jobs, "Invitation queued." |
| `ForgotPasswordSpinnerTest` | 2 | The spinner only while sending (script run in Node) |
| `FadedRowMenuTest` | 1 | A completed row is not faded while its menu is open |
| `TableFloatingButtonTest` | 1 | Room under the table for the floating button |
| `TaskProjectChoiceTest` | 17 | G41: the project list in both dialogs on both pages, disabled entries with a reason, a save keeps the project, Independent and other projects refused without the right |
| `TeamEditControlTest` | 5 | Edit Team for owner and admin, disabled for a viewer, the dialog's form, an emptied slug |
| `AvatarAccessTest` | 21 | G38 to G40: private disk, owner and team mates only (every role), 404 for guests and strangers, access gone on leave or removal, archived shared team, private cache, unknown and missing files, old address, previous page kept, moving old uploads |
| `PasskeySignInTest` | 10 | G34: button, sign-in without a password, intended page, remember, unknown passkey, password still works, outside the G32 limit, the button's script and message (needs `node`) |
| `AvatarTest` | 22 | G35: type and size, replace, remove, account deletion, own avatar only, shown to team mates, initials without one |
| `OverdueDisplayTest` | 6 | G27: group and red date per case on the Tasks page and project page, no view decides overdue by itself |
| `RemovedRoutesTest` | 14 | P3-05: each removed page is 404, non-numeric ids are 404 on both databases, the settings table is gone |
| `OverdueRuleTest` | 9 | G26: due today, yesterday, completed, and the dashboard and report agree |
| `TeamReportsTest` | 32 | P2-15, G25: figures per role, project filter, range limits, 404, export control, archived mark, CSV equals page, formula neutralising, no writes, mockup gone |
| `GlobalSearchTest` | 33 | P2-14: visibility per role and non-member, links, case, literal wildcards, ten per group, short input runs no search, archived label, top-bar form |
| `TaskWatchersTest` | 32 | P2-12, G21: watch and unwatch per role, no duplicate row, default watchers and backfill, unassign keeps the watch, leave, removal and account deletion, notifications, archived refusal, 404, watch list and controls |
| `NotificationsTest` | 33 | P2-11: recipients per event, never the actor, removed members, archived scope, one mail per recipient with the open link, bell count, mark read / all, 404 on invisible targets, filter, pagination, overdue banner |
| `ActivityLogTest` | 30 | P2-10: one entry per listed action with actor and scope, nothing for small changes, D2 personal tasks, visibility, removed member, deleted author, hard delete versus archive, filters, pagination, 404 |
| `DashboardAggregationTest` | 18 | P2-17: numbers match /tasks, top-level only, ProgressService, recent tasks, chart day and month rules, query count does not grow with the data, G18 trend (P2-10) |
| `SubtaskUiTest` | 31 | P2-09: add per role, project inheritance, three-level limit at create and move, G17 progress order, trash and restore, top-level lists, panel, archive, 404 |
| `TaskStatusChangeTest` | 29 | P2-08: status change per role, stale card, completed_at, G14 progress, archive, 404, row menu and board cards |
| `TeamTagsTest` | 41 | P2-07: default categories, manage rights per role, tagging rules, detach on delete, filters, chips, archive, 404 |
| `TaskChecklistTest` | 44 | P2-06: tick and edit rights per role, G14 progress roll-up, order, archive, trash and restore, 404, panel and ability buttons |
| `TaskCommentsTest` | 52 | P2-05: post, edit, delete, reply per role, one-level replies, archive, independent tasks, deleted author, 404, panel and ability buttons |
| `TeamPolicyTest`, `ProjectPolicyTest`, `TaskPolicyTest` | 24 + 22 + 22 | Every ability per role, effective role, project-over-team override |
| `MemberManagementPolicyTest` | 21 | Actor role × target role for remove and re-role |
| `PolicyCoverageTest` | 3 | Fails if a policy ability has no listed test |
| `AuthorizationEnforcementTest` | 26 | 404 for outsiders, 403 for missing rights, per route |
| `ForeignIdValidationTest` | 20 | IDOR checks for `team_id`, `project_id`, `parent_task_id`, `assignee_ids` |
| `ProjectScopeTest` | 5 | `project_id` / `project_slug` scoping |
| `EmailVerificationGateTest` | 21 | `verified` middleware on app routes |
| `MassAssignmentTest` | 5 | Forged `user_id`, `owner_id`, `created_by`, `completed_at` |
| `InvitationSendingTest` | 23 | P2-04: who may invite which role, mail recipient and URL, hash only in the database, unique token, duplicate pending, invite form per role |
| `InvitationAcceptTest` | 23 | P2-04: email match (Q7), single use, expired, revoked, declined, archived, no downgrade, banner |
| `InvitationManageTest` | 23 | P2-04: resend (new token, expiry, old link dead), revoke, admin on admin invitation, 404, archived, pending list |
| `SchemaFixesTest` | 22 | D1 to D5 (pivot, nullable scopes, role cast, hashed tokens, legacy upgrade, full seed) |
| `LegacyAssigneeRemovalTest` | 7 | `assignee_id` removal and data move |
| `MemberRemovalCascadeTest` | 12 | Q18: memberships and assignments cancelled on leave or removal, creators notified (P1-11) |
| `LastOwnerGuardTest` | 15 | The last owner cannot be removed, leave or be demoted at service level (P1-11 fix) |
| `ArchiveReadOnlyTest` | 34 | Read-only archive in every policy and over HTTP (P1-15) |
| `ArchiveServiceTest` | 14 | `archive` and `restore` in the team and project services (P1-15) |
| `HardDeleteTest` | 40 | Foreign key refusal, impact counts, counted confirmation, team and project hard delete (P1-15) |
| `AccountDeletionForeignKeyTest` | 6 | `tasks.user_id` and `teams.owner_id` refuse a user delete, trashed tasks included (P1-14) |
| `AccountDeletionTest` | 50 | Q23, G3 and G9: blocked sole owner, team reassignment, assignments, independent tasks with counted confirmation, solo team archive and delete, archived teams, comments and logs kept, events and invitations reassigned, watchers deleted (P1-14), owner watches handed-over tasks (G24) |
| `PolicyDenialReasonTest` | 41 | Q26: the denial message of every team, project and task rule comes from `DenialReason` (P1-17) |
| `DisabledControlsTest` | 128 | Q26: `x-ability-button` for every role and ability, the real team, project and task pages, archive reasons, non-members (P1-17) |
| `TeamMemberManagementTest` | 64 | P2-03: role change, remove, leave and transfer through the routes per role and action, last-owner guard, archived team, team floor, no add route, 404 (Q5, Q18, Q22, Q29) |
| `ProgressServiceTest` | 17 | G11: percent rounding, subtasks, trashed tasks and archived projects left out, 0% without tasks, list scope equals the direct count |
| `TeamWorkspacePageTest` | 30 | P2-02: real projects through the visibility scope, archived badges, task counts, G11 team progress, members, New project control per role, 404 (Q26, Q29) |
| `ProjectRoleOverrideTest` | 41 | P2-18: who sets which role, owner and self protection, the viewer floor, team members only, removal, archive, 404, members list and controls |
| `ProjectWorkspacePageTest` | 46 | P2-01: tasks grouped by status, subtask and trash exclusions, visibility scope, effective member roles with "from team", archived banner, create, edit, delete and archive controls per role, 404 (Q3, Q26, Q27, Q29) |
| `TeamMembersPageTest` | 21 | P2-03: members list with roles, every control enabled or disabled with its reason per role, archived team, no per-project exclusion (Q26, Q29) |
| `ArchiveRestoreScreensTest` | 38 | P2-16: archive and restore routes per role, banner, archive and restore buttons, team restore keeps projects archived on their own, 404 (Q24, Q27) |
| `HardDeleteDialogTest` | 33 | P2-16: delete control states, dialog markup, impact route counts, stale count answers 422 and deletes nothing, reload then succeed (Q24, G8) |
| `TaskTrashTest` | 24 | P2-16: Trash page, cascade-only restore, earlier subtask stays deleted, archived project refusal, roles, 404 (Q20, Q27) |
| `WalkthroughPolishTest` | 40 | walkthrough 12 to 20: tooltip reason, one badge, csrf meta, gradient button, titles, flash text and position, owner select, delete reasons, icon font |
| `DashboardVisibilityTest` | 7 | walkthrough 6: visible-scope counts, recent tasks, labels, weekly and monthly charts |
| `ProjectListProgressTest` | 3 | walkthrough 5: list and page show the same G11 percentage |
| `CreateEntryPointsTest` | 17 | walkthrough 7, 9, 11: top-bar button per role, `?create=1`, project and team preselect, team error |
| `TasksFilterBarTest` | 9 | walkthrough 8: filter controls and results |
| `WalkthroughCopyAndScriptsTest` | 3 | walkthrough 4, 10: delete copy, no duplicate `bars` on the reports page, no unguarded search script |
| `TasksPageDialogsTest` | 4 | walkthrough 3: dialogs and the new task button are inside the single `taskPage()` root in list, board and table |
| `SettingsPageTest` | 12 | walkthrough 1: form method agrees with the route, name, email and theme save, toggles ("on", 0), visible errors and saved notice |
| `TaskProgressDefaultTest` | 8 | walkthrough 2: empty Progress is 0 on create, kept on update |
| `EmailChangeReverificationTest` | 8 | Q25: unverify, one notification, `verified` redirect, unchanged email, invalid or taken email, in the settings form and the Fortify action (P1-16) |
| `TeamOwnershipTest` | 28 | Ownership transfer, owner_id sync, service-level admin rules (P1-13) |
| `SubtaskAndMoveRulesTest` | 26 | Q19 subtask project rule, Q20 cascade and restore, Q21 move rule, preview and assignment cancellation, assignee sync on update (P1-12) |
| `DashboardWeeklyChartTest` | 3 | One bar per day with its count and label, a height to be a percentage of, an empty bar and 0 for a day with nothing |
| `DemoSeederTest` | 7 | P4-06: team, roles, data in every status, refuses in production, not part of the default seeding |
| `DeleteProjectDialogTest` | 2 | Archive then delete: password asked, wrong one refused, right one deletes; the dialog's script runs (needs `node`) |
| `ExampleTest` (Feature, Unit) | 1 + 1 | Skeleton placeholders |

| Area | Now | Target |
|---|---|---|
| Auth | Covered, 2FA and passkeys included | None |
| Tasks | Lifecycle, permissions, foreign ids | Filters, three layouts, subtasks, comments |
| Teams / Projects | Create, update, delete permissions | Members, invitations, archive |
| Authorization | Every ability × role, IDOR, mass assignment | Q18 to Q29 rules (list below) |
| Dashboard / Settings | Stats scope and counts, settings validation | None |
| Services | Indirect only | Unit tests for slug uniqueness, `completed_at` rules |
| Overall | Policies and request validation covered | About 70% line coverage and 100% of policies |

The default run uses in-memory SQLite (`phpunit.xml`). Run the suite on PostgreSQL too (see the Database paragraph below). SQLite migration caveat is described further down.

**CI state:** `.github/workflows/ci.yml` (P4-02) runs on pushes and pull requests to `master`: Pint check, PHPStan, tests on SQLite, tests on a PostgreSQL 17 service, `composer audit --abandoned=report`. It passed on the pushed commit `89f4587` (2026-12-24), all five jobs: Pint, PHPStan, Tests (SQLite), Tests (PostgreSQL) and Composer audit. That commit moved `spomky-labs/pki-framework` from 1.6.4 to 1.7.0 for `PKSA-5fcg-ymjr-sx1z` (medium); no other package changed. `composer audit` now reports no advisories, only the abandoned package `mrpunyapal/peststan`. The run on `0868586` had failed in Composer audit on that advisory. The run on `f61f601` had failed in Tests (PostgreSQL) on `DueDateTest`, which depended on a random start date; fixed in `adc40d5`.

**Main paths (P4-03):** each area has a feature test of its main path over HTTP, so no test was added.

| Area | Test |
|---|---|
| Sign-in and sign-out | `AuthenticationFlowsTest`, `PasskeySignInTest`, `PasskeyTwoFactorTest` |
| Team create and invite | `TaskManagerTest`, `InvitationSendingTest` |
| Project create and archive | `TaskManagerTest`, `ArchiveRestoreScreensTest` |
| Task create and status change | `TaskManagerTest`, `TaskStatusChangeTest` |
| Comments, watchers | `TaskCommentsTest`, `TaskWatchersTest` |
| Calendar event, search | `CalendarTest`, `GlobalSearchTest` |
| Reports, settings | `TeamReportsTest`, `SettingsPageTest` |

## Determinism (G56)

No test depends on the real clock or on a random value that changes what it checks. The factories pick dates from the real clock (and `travelTo` does not move it for `fake()`), so a test that checks a date, a rate or a sort order sets the values itself or pins the reference date. Tests that build dates from `now()` pin it to 2026-06-17 12:00, a Wednesday noon in the middle of a month.

## Test list for the scenario rules (Q18 to Q29)

One line per decision. Write each test before the code (Pest, run on SQLite and PostgreSQL). Roadmap IDs are in [06](06-roadmap.md).

| Q | Test (Feature unless noted) | Item |
|---|---|---|
| Q18 | Removing or leaving a member deletes their `project_members` rows for that team's projects only, cancels their assignments there only (assignments in other teams and on independent tasks stay), and leaves every task in place. Soft-deleted tasks have their assignments cancelled but are not notified about. Each creator of an affected live task is notified once, with all their affected tasks. The leaving person is never notified about their own tasks. No notification is sent when nothing was cancelled. The last owner cannot be removed or leave (`LastOwnerException`, nothing changes). Implemented in `TeamService::removeMember()` and `leave()`, reachable from the team page since P2-03 (`TeamMemberController`) | P1-11 |
| Q19 | Creating or updating a subtask with a parent in another project, or an independent parent with a project, fails validation. An independent parent accepts only independent subtasks. A subtask cannot be moved to another project on its own (validation error on `project_id`, `DomainException` in `TaskService::move()`), but can be detached and moved in one request | P1-12 |
| Q20 | Soft-deleting a parent soft-deletes all its subtasks (nested levels too), each marked with `deleted_with_task_id`. Restoring the parent restores the marked subtasks together. A subtask deleted earlier is not restored, even in the same second. Restoring a middle task restores only its own cascaded subtasks. Works through the delete route and `TaskService::restore()` **Trash and restore through HTTP in P2-16** (`TaskTrashTest`): a restore of the parent leaves the earlier-deleted subtask in the trash, and a task of an archived project cannot be restored. | P1-12 |
| Q21 | Moving a task needs `createTask` on the target (viewer and non-member are rejected). `GET tasks/{task}/move-preview?project_id=` returns the warning data (affected task ids, assignees who lose access with their task ids) and saves nothing. After saving, only those lose their assignment, and the redirect carries them in the `removed_assignees` flash. Subtasks, including nested and soft-deleted ones, move with the parent (G2). Moving to "no project" needs no target right, and assignees who are not the actor's teammates lose their assignment | P1-12 |
| Q22 | Admin cannot add, demote, remove or invite an admin, nor set the owner role. Admin can still manage members and viewers (member and viewer only). Owner can do all of it except set the owner role. Nobody invites an owner. The service applies the same rules when it is given the acting user (`AuthorizationException`). Transferring ownership: the successor must already be a member (`OwnershipTransferException` otherwise, nothing changes), the old owner becomes an admin, other owners stay, `teams.owner_id` always equals an owner-role member, and the team keeps at least one owner through chains of transfers, removals and demotions. Covered in `TeamPolicyTest`, `MemberManagementPolicyTest` and `TeamOwnershipTest` | P1-13 |
| Q23, G9 | Deleting an account is blocked for the sole owner of a team that has other members and succeeds after transfer. Created tasks in team projects move to the team owner and survive. Independent tasks are listed in the confirmation and then deleted. Assignments are removed. Comments and activity log entries survive with a null author, events and invitations of a team pass to its owner and pending invitations stay pending, personal events and watchers are deleted (G9). A sole owner with no other members has the team archived and hard deleted, and the deletion is refused when the counts are missing or stale. An archived team does not block the account deletion. Run on SQLite and PostgreSQL (foreign-key cascades differ). **Implemented in P1-14**, both databases green | P1-14 (done) |
| Q24 | Hard delete is only possible on an archived team or project. It rejects a request without the exact task and subtask counts (missing, wrong, or stale after a task was added) and deletes nothing. The counts include trashed tasks and subtasks and a legacy subtask outside the project, and the confirmation text says so. The database refuses to delete a project or team that still has tasks, and after a delete no task has a NULL project. Owner only for teams, owner and admin for projects (G8). `projects.deletion-impact` and `teams.deletion-impact` return the counts and text **Screens in P2-16:** the delete dialog sends the counts the impact route showed, a stale count answers 422 and nothing is deleted, and on an active item the control is disabled with the Archive-first reason. | P1-15 |
| Q25 | Changing the email sets `email_verified_at` to null, sends one verification notification, and the `verified` middleware redirects the user until they verify. Covers `SettingsController::update` and the Fortify profile action. An unchanged email keeps verification. **Implemented in P1-16**, both databases green | P1-16 (done) |
| Q26 | View tests assert that a forbidden action renders as a disabled control with the reason text (not removed from the markup) for each role, and that a non-member still gets 404. The tests read `data-ability`, `data-target` and `data-allowed` from the markup, so they do not depend on styling. **Implemented in P1-17**, both databases green | P1-17 (done) |
| G22 | Each role sees only the tasks and events it can see. Owner, admin and member create team and project events, a viewer cannot. Only the creator, an owner or an admin edits or deletes one. A personal event is visible to its owner only. An archived project or team shows its tasks and events and refuses every write. Non-members get 404. **Implemented in P2-13**, both databases green | P2-13 (done) |
| G23 | A creator demoted to viewer cannot edit or delete their team or project event and sees the reason. **Implemented**, both databases green | P2-13 (done) |
| G24 | The team owner is listed as a watcher of each handed-over task and is notified. The deleted user's watches are removed. **Implemented**, both databases green | P1-14, P2-12 (done) |
| Search | Each role finds only what it can see, a non-member finds nothing of other teams, `%` and `_` match literally, matching ignores case on both databases, archived items are labelled, under two characters nothing is searched. **Implemented in P2-14** | P2-14 (done) |
| G25 | Each role counts only tasks it can see. A non-member gets 404 on the page and the export. 366 days is accepted and more is refused. Archived projects are marked. The CSV has the page's numbers. Export writes nothing. **Implemented in P2-15**, both databases green | P2-15 (done) |
| G26 | A task due today is not overdue, one due yesterday is, a completed one never is. The dashboard and the team report show the same number. **Implemented**, both databases green | P2-15, P2-17 (done) |
| G27 | A completed task is never red or in "Overdue", a task due today is not red, one due yesterday is red and in the group. **Implemented**, both databases green | P2-08, P2-17 (done) |
| G30 | A due date is the same day for users in Asia/Gaza and UTC, yesterday is overdue for both, and the migration keeps the date part and every child row. **Implemented** | P3-01 (done) |
| G31 | Each password, 2FA, passkey and deletion action is refused without the current password and changes only the caller. **Implemented** | P3-01 (done) |
| G32 | The sixth wrong password within a minute is refused with a wait time, the right one works after it, another user is not affected. **Implemented** | P3-06 (done) |
| G33 | Each error code shows its page, the 500 page has no stack trace, sign-in returns only to pages inside the app, and owner actions need the password on top of the role. **Implemented** | P3-03, P3-06 (done) |
| P3-05 | Every removed URL answers 404 and the app boots and passes on both databases. **Implemented** | P3-05 (done) |
| G28, G29 | `/terms` and `/privacy` open without sign-in and are linked. Times round-trip between timezones and are stored in UTC, each role changes only its own settings, an invalid timezone is refused. **Implemented** | P3-02 (done) |
| P3-04 | Every added index exists on both databases, and each list filter returns only literal matches for `%` and `_`. **Implemented** | P3-04 (done) |
| G21 | Every role that can see a task watches it and removes its own watch, viewers included. Watching twice keeps one row. Creator and assignees watch by default and unassigning keeps it. Leaving, removal and account deletion remove watches. Watchers who can see the task are notified like assignees, others get nothing. Watch and unwatch are refused in an archived project or team, and non-members get 404. **Implemented in P2-12**, both databases green | P2-12 (done) |
| Q27 | Every write ability (update, archive, invite, member changes, leave, transfer, create project or task, update, progress, assign, delete, comment, watch) returns false for every role on an archived team or project, and for tasks of a project in an archived team. View stays allowed. Owner and admin restore, others cannot. A project in an archived team cannot be restored alone. Restoring re-enables writes. Independent tasks are unaffected **Archive and restore screens in P2-16:** each role on each action, and a team restore keeps projects archived on their own. | P1-15 |
| Q28 | Resend replaces the token hash, resets `expires_at` to seven days, and the old token no longer works. An admin can revoke a pending invitation, a member cannot, and an accepted invitation cannot be revoked. Admins cannot resend an admin invitation | P2-04 |
| Q29 | A team member with no project row, and one whose project role is viewer, can still view every project in the team. No policy or request lets a project role remove that access. Non-members of the team get 404 | extends P1-08 |

## Tooling

| Tool | State | Action |
|---|---|---|
| Pint | Installed, clean | Run `vendor/bin/pint --dirty --format agent` before each commit |
| PHPStan 2.4 with Larastan 3 | Level 5 over `app` and `tests` (`phpstan.neon`), no baseline, no ignores. `RefreshDatabase` sits in `Tests\TestCase` so test closures are typed | Raise the level later |
| Pest 4 | Installed. Existing tests are PHPUnit-style classes | Write new tests in Pest style or keep one style |
| CI | GitHub Actions workflow, PHP 8.4 (`composer.json` requires `^8.4`), Node 24 | None |
| `mrpunyapal/peststan` | Types Pest tests for PHPStan. Marked abandoned | Replace with `pestphp/pest-plugin-phpstan` when moving to Pest 5 |
| Dependencies | Updated in P4-02 to clear 189 advisories; `laravel/ai` removed; `composer audit` clean | CI reports new advisories |
| Pail / Boost | Installed (dev) | None |

## Environment settings

| Setting | `.env.example` | Working `.env` | Required for production |
|---|---|---|---|
| `DB_CONNECTION` | `pgsql` (aligned in P1-02) | `pgsql` | `pgsql` (Q4) |
| `APP_DEBUG` | `true` | `true` | `false` |
| `APP_ENV` | `local` | `local` | `production` |
| `APP_NAME` | `Apex Task` | not checked | `Apex Task` |
| `MAIL_MAILER` | `log` | `log` | Real SMTP or provider (verification, reset, invitations need it) |
| `BROADCAST_CONNECTION` | `log` | `log` | Unchanged unless real-time is added |
| `QUEUE_CONNECTION` | `database` | not checked | `database`, with a worker running: every email is queued (G58) |
| `SESSION_DRIVER`, `CACHE_STORE` | `database` | not checked | Keep, tables exist |

**Database (decided Q4, 2026-12-20):** PostgreSQL is the default for dev, CI and prod, and `.env.example` now says so. SQLite stays allowed for the default `php artisan test` run (in-memory, see `phpunit.xml`) only while the suite also passes on PostgreSQL. Run it against a throwaway database, never the dev one:

```bash
createdb todo_list_test
DB_CONNECTION=pgsql DB_DATABASE=todo_list_test php artisan test --compact
```

`RefreshDatabase` wipes the target database, so always override `DB_DATABASE` as shown.

Never commit `.env`. It is gitignored and was not committed.

## SQLite migration caveat

On SQLite, dropping or altering a foreign-key column on a table that other tables reference rebuilds the table, and the rebuild cascade-deletes the child rows (verified: dropping `tasks.assignee_id` erased `task_assignments` and `task_comments`). `migrate` wraps SQLite migrations in a transaction, where foreign keys cannot be switched off. Any migration that drops or changes such a column on `tasks`, `projects`, `teams` or `users` must either run with `$withinTransaction = false` and disable foreign keys around the change (see `drop_assignee_id_from_tasks_table`), or be tested on PostgreSQL only. PostgreSQL is not affected. `restrict_user_delete_on_tasks_and_teams` follows this pattern and was checked on a file database with data: projects, tasks and assignments survived `migrate` and `migrate:rollback`.

## Deployment checklist

The full list is in [09-production-checklist.md](09-production-checklist.md).

1. Set production env values above and a fresh `APP_KEY`.
2. `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`.
3. `php artisan migrate --force`. Do not seed demo users in production.
4. `php artisan config:cache route:cache view:cache`.
5. Run a queue worker: every email is queued (G58), so without one no mail is sent (`docs/09`).
6. Serve over HTTPS, set `SESSION_SECURE_COOKIE=true`, and set `APP_URL`.
7. Configure a scheduler entry only if scheduled jobs are added (`routes/console.php` has none).
8. Verify `GET /up` health route.

## Repository hygiene

| Item | State |
|---|---|
| Uncommitted | `database/seeders/UserSeeder.php`, `public/user.png`, `resources.zip`, three `tailwindcss-development` skill folders |
| `resources.zip` | Binary archive of `resources/`. Should not be tracked |
| README | Replaced in P4-04 |
