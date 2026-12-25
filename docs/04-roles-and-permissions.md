# 04. Roles and Permissions

**Status: decided 2026-12-20** (Q1 to Q29 in [08-open-questions.md](08-open-questions.md)). Enforced by `TeamPolicy`, `ProjectPolicy` and `TaskPolicy`. The Q1 to Q17 rules are in the code. The scenario rules Q18 to Q29 are decided and marked **(P1-xx)** where the code still has to catch up, see [06](06-roadmap.md).

## Current behaviour (verified)

Verified at commit `05e9809` (after P1-10).

| Actor | Can do today |
|---|---|
| Guest or unverified user | Redirected to login or to the verification notice on every app route |
| Any verified user | Create a team (becomes owner). Create independent tasks. Create a project only in a team where they are Member or above. Create a project task only where they hold at least Member. A project or team named in a create form that they may not use is refused before the form is validated (G48): 403, or 404 for a non-member. Attach only parents and assignees they are allowed to use (validation error otherwise) |
| Non-member of a record | 404 when loading a task, project, team or event by id, or by `project_id` / `project_slug`, and on everything under it. For a project and what belongs to it, a member is a current member of the project's team (G42). Anyone else is a non-member, even for a project or a project task they created or were assigned to, and every change they send is refused |
| Member who can see a record but lacks the right | 403 (the policies in this document are enforced on every existing route) |
| A request the user may not make (G47) | The permission check runs first: 403 whether or not the request includes a password or other fields (a non-member still gets 404). Validation, the password included, runs only for a user who has the right |
| Assignee without edit rights | Can change status and progress only. Other fields in the request are dropped |
| Team member without a project row | Has the team role on every project in the team, and sees its tasks |

**Where the code still differs from the decisions in this document**

| Decision | Code today | Fixed by |
|---|---|---|
| Q22: only the owner manages admins | An admin can remove or re-role another admin (only owners are protected) | P1-13 |
| Q18: leave or removal cancels project memberships and assignments | **Implemented** in `TeamService::removeMember` and `leave` (P1-11), reachable from the team page since P2-03 | P1-11, P2-03 (done) |
| Q24 and Q27: archive first, read-only archive, no silent orphaning | **Implemented in P1-15** (policies and services) and **P2-16** (routes, buttons, banner, counted delete dialog) | P2-16 (done) |
| Q25: email change resets verification | **Implemented in P1-16.** Both profile paths call `UserService::updateProfile` | P1-16 (done) |
| Q26: disabled controls with reasons | **Implemented in P1-17** for the controls that exist today (see the UI rule below) | P1-17 (done) |

## Role definitions

| Role | Scope | Source |
|---|---|---|
| Owner | Team, project | `team_members.role = owner`, `teams.owner_id`. A project owner is the team owner, or the holder of the project's owner membership (written for the creator at creation, G42) |
| Admin | Team, project | role column |
| Member | Team, project | role column |
| Viewer | Team, project | role column (read-only) |
| Assignee | Task | row in `task_assignments` |
| Creator | Task | `tasks.user_id` |
| Non-member | none | no row |

Team role is the default on every project in the team. A project role **overrides** it, whether it raises or narrows it (Q3). Nothing narrows below viewer: a team member always has at least viewer access to every project in the team, and v1 has no per-project exclusion (Q29). **G12:** a project role is admin, member or viewer. The owner role is not assignable at project level: the creator holds it through the project membership written at creation, and the team owner is owner on every project. **G42:** creating a project gives no role by itself. A role comes only from current team and project memberships (Q18), and the creator field is history, not access. Only team members can have a project role. Removing the override returns the person to the team default. The project owner (project membership or team owner) sets and changes project admins; a project admin manages members and viewers only. Nobody changes their own project role or the owner's, and an archived project or team refuses every change (Q27).

## Team permissions

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| View team and members | ✓ | ✓ | ✓ | ✓ | ✗ |
| Fetch the avatar of another member of this team (G39; your own is always yours) | ✓ | ✓ | ✓ | ✓ | ✗ (404, unless another team is shared) |
| Edit name, description, color (G49: the team card's gear opens Edit Team; without the right there is no gear; G51: the workspace header tile shows that color, or a default one) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Archive team (Q24, Q27) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Restore an archived team | ✓ | ✓ | ✗ | ✗ | ✗ |
| Hard delete team: only while archived, with the counted confirmation (Q24, G8). Disabled reason: owner "Archive it first…", everyone else "Only the owner can delete." (walkthrough 19) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Invite members as member or viewer (P2-04: `TeamPolicy::invite` returns the reason; a member or viewer sees the form disabled with "Only owners and admins can do this.") | ✓ | ✓ | ✗ | ✗ | ✗ |
| Invite as admin (Q22) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Resend or revoke a pending or expired invitation (Q28, G4; `resendInvitation`, `revokeInvitation`; an admin on an admin invitation sees "Only the owner can change or remove admins."; accepted, declined and revoked ones cannot be resent or revoked) | ✓ | ✓ (member and viewer invitations) | ✗ | ✗ | ✗ |
| Accept or decline an invitation (Q6, Q7): only the account whose email equals the invited email, verified, invitation pending and team not archived. Others get a message on the link and 404 on the id routes | invited person | | | | |
| See the invitation list of a team | ✓ | ✓ | ✗ | ✗ | ✗ |
| Change roles of members and viewers (admins only between member and viewer) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Add, remove or change an **admin** (Q22, P1-13) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Remove a member or viewer | ✓ | ✓ | ✗ | ✗ | ✗ |
| Leave team (see Q18 below) | ✗ (transfer first) | ✓ | ✓ | ✓ | n/a |
| Create project in team | ✓ | ✓ | ✓ | ✗ | ✗ |
| See the team's labels and categories (G15) | ✓ | ✓ | ✓ | ✓ | ✗ (404) |
| Create, rename, recolour and delete labels and categories (G15; `TeamPolicy::manageTags`, a member or viewer sees "Only owners and admins can do this.") | ✓ | ✓ | ✗ | ✗ | ✗ |
| Transfer ownership to an existing member (the old owner becomes admin, Q22, P1-13) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Change anything while the team is archived (Q27) | ✗ | ✗ | ✗ | ✗ | ✗ |

## Project permissions

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| View project, tasks, activity | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit project details, status (G49: the project workspace header has an Edit control; without the right there is none; G50: the deadline is saved as the due date; G51: a save from the workspace stays there, with errors in the dialog) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Archive project (Q24, Q27) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Restore an archived project (not while its team is archived) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Hard delete project: only while archived, with the counted confirmation (Q24, G8). Disabled reason: owner and admin "Archive it first…", member and viewer "Only owners and admins can do this." (walkthrough 19) | ✓ | ✓ | ✗ | ✗ | ✗ |
| Change anything while the project is archived, including its tasks (Q27) | ✗ | ✗ | ✗ | ✗ | ✗ |
| Set or remove a project role override (G12, P2-18): admin, member or viewer, only for team members. Never removes a team member's viewer floor (Q29) | ✓ | ✓ (member and viewer overrides only) | ✗ | ✗ | ✗ |
| Set or change a **project admin** override (G12) | ✓ | ✗ | ✗ | ✗ | ✗ |
| Create tasks (creator must hold at least Member) | ✓ | ✓ | ✓ | ✗ | ✗ |

## Task permissions

| Action | Project owner/admin | Project member | Viewer | Assignee | Creator | Non-member |
|---|---|---|---|---|---|---|
| View | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit all fields | ✓ | ✓ | ✗ | ✗ | ✓ (independent tasks; on project tasks the role decides) | ✗ |
| Change status / progress only | ✓ | ✓ | ✗ | ✓ | ✓ | ✗ |
| Change status from a list row or by dragging a board card (G16, P2-08): the same rule as the line above. A drag changes the status only, never the project, assignees or order. A stale card (status already changed by someone else) gets the current status back and nothing is overwritten. The list's completion checkbox follows this line: disabled with the reason otherwise | ✓ | ✓ | ✗ | ✓ | ✓ | ✗ |
| Assign / unassign | ✓ | ✓ | ✗ | ✗ | ✓ | ✗ |
| Add or remove a task's labels and set its category (G15): the same people as edit all fields, and only from the task's own team | ✓ | ✓ | ✗ | ✗ | ✗ (independent tasks have none) | ✗ |
| Tick or untick a checklist item (P2-06): the same people as status and progress | ✓ | ✓ | ✗ | ✓ | ✓ | ✗ |
| Add, edit, delete or reorder checklist items (P2-06): the same people as edit all fields. Assignees cannot | ✓ | ✓ | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Delete | ✓ (any task) | own tasks only | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Comment, reply (G13: viewers included; a reply goes under a top-level comment only) | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit your own comment (G13) | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit someone else's comment | ✗ | ✗ | ✗ | ✗ | ✗ | ✗ |
| Delete your own comment | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Delete someone else's comment on a project task | ✓ | ✗ | ✗ | ✗ | ✗ | ✗ |
| Post, edit, delete or reply while the project or its team is archived (Q27) | ✗ | ✗ | ✗ | ✗ | ✗ | ✗ |
| Watch and unwatch your own watch (G21, P2-12): the same right as viewing, viewers included | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Watch or unwatch while the project or its team is archived (Q27, G21) | ✗ | ✗ | ✗ | ✗ | ✗ | ✗ |
| Move to another project (actor must be a member of the target, with a warning listing assignees who lose their assignment, Q21, P1-12) | ✓ | ✓ | ✗ | ✗ | ✗ (independent: creator) | ✗ |
| Add a subtask (P2-09, G17): the same people as edit all fields, on a parent that is at most at level two, in the parent's project. Edit, tick and delete a subtask follow the normal task rules, because it opens the same details dialog | ✓ | ✓ | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Soft delete parent: subtasks go with it, restore brings back only the subtasks the cascade deleted (Q20, P1-12) | ✓ | own tasks only | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Restore a task from the Trash (Q20, P2-16): same people as delete, never while the project or its team is archived (Q27), never while the parent is still in the trash (G10) | ✓ | own tasks only | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Any change while the project is archived (Q27) | ✗ | ✗ | ✗ | ✗ | ✗ | ✗ |

On a project task, the Assignee and Creator columns apply only to people who are current members of the project's team (G42).

## Calendar and event permissions (G22)

The calendar shows the due dates of the tasks the user can see (the task visibility scope) and the events the user can see. The role below is the team role, or for an event of a project the effective project role (Q3).

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| See a team or project event | ✓ | ✓ | ✓ | ✓ | ✗ (404) |
| Create a team or project event | ✓ | ✓ | ✓ | ✗ | ✗ (404) |
| Edit or delete an event you created (G23: only while you may still create it) | ✓ | ✓ | ✓ | ✗ | ✗ (404) |
| Edit or delete someone else's event | ✓ | ✓ | ✗ | ✗ | ✗ (404) |
| Create, edit or delete while the project or its team is archived (Q27) | ✗ | ✗ | ✗ | ✗ | ✗ |

A **personal event** has no team or project. Only its owner creates, sees, edits and deletes it; everyone else gets 404.

**Rules in the code (P2-13):** `EventPolicy` (`view`, `create`, `update`, `delete`). A creator who is demoted to viewer loses edit and delete (G23), and one who can no longer see the event gets 404. On a project event the effective project role counts, so a team admin narrowed to viewer on that project cannot change someone else's event there. Where an event belongs is fixed when it is created. A scope the user cannot create in is listed, disabled, with the reason.

**Routes:** `GET /dashboard/calendar` (`view` month or week, `date`, `team_id`, `project_id`; a team or project the user cannot see is 404), `GET calendar/tasks/{task}` (opens the task, visibility scope), `POST events`, `GET events/{event}` (the fragment in the dialog), `PATCH` and `DELETE events/{event}`. Events are read through `EventService::queryForUser`, tasks through `TaskService::queryForUser`.

## Reports (G25)

A report is for one team and counts only tasks the reader can see.

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| See the team's reports page | ✓ | ✓ | ✓ | ✓ | ✗ (404) |
| Export the report as CSV | ✓ | ✓ | ✓ | ✓ | ✗ (404) |

Reading a report writes nothing, so an archived team or project can still be reported on. Archived projects are included and marked. The range is at most 366 days.

**What is counted (P2-15):** live top-level tasks of the team's projects that the reader can see, as on the dashboard and in progress (G11), so subtasks and independent tasks are left out. "Completed in the period" uses `completed_at`, else `updated_at`. Status, overdue and open-per-assignee describe the moment of reading, not the range. Overdue is G26: not completed and due before the viewer's today (G29), so a task due today does not count. The range is read as days in the viewer's timezone. The dashboard uses the same definition. A task with several assignees counts for each.

**Routes:** `GET teams/{team}/reports` and `GET teams/{team}/reports/export` with `from`, `to` (`Y-m-d`) and `project_id`. `TeamPolicy::viewReports` (every team role, archived teams too). A non-member, or a project outside the team, gets 404. A refused range returns to the report with the message. CSV cells that look like formulas are prefixed with `'`.

**Independent tasks (no project):** only the creator and assignees can see them. The creator has full rights. Assignees change status and progress only, comment and watch (Q1); on an independent task the creator and assignees are the only people who can comment, and the creator may delete any comment there (G13). Subtasks of an independent task are independent (Q19). A task moved to no project keeps the assignees who share a team with the actor and loses the others, with the Q21 warning (G6).

**Checklist routes (P2-06):** `GET tasks/{task}/checklist` (the fragment), `POST` (add), `PATCH tasks/{task}/checklist/{item}` (edit), `POST …/{item}/toggle` (tick, `updateProgress`), `POST …/{item}/move` (`direction` up or down), `DELETE …/{item}`. All but the tick use `update`. `TaskPolicy::updateProgress` now returns the denial reason like the other task abilities. Non-members get 404 through the task binding.

**Labels and categories (P2-07, G15):** `GET teams/{team}/tags` (everyone in the team), `POST teams/{team}/labels` and `/categories`, `PATCH` and `DELETE …/labels/{label}` and `…/categories/{category}` (`TeamPolicy::manageTags`: owner and admin, never on an archived team). A label or category of another team answers 404. Tagging goes through `tasks.store` and `tasks.update` (`label_ids[]`, `category_id`), checked against the project's team; assignees who cannot edit fields have them dropped, as for every field.

**Status change (P2-08, G16):** `PATCH tasks/{task}/status` with `status` and an optional `from`. It uses `TaskPolicy::updateProgress`, so a viewer gets 403 with the reason and a non-member 404. A `from` that is no longer the task's status returns 409 with the current card (JSON) or a redirect with an error message (form), and nothing is written. The list menu posts a form and returns to the Tasks list with the message, so the row, groups and counts are reloaded (filters are cleared, as after the other task saves); the board menu and drag stay on the page. It never touches the project, assignees or other fields.

**Subtasks (P2-09, G17):** at most three levels (task, subtask, sub-subtask). A task with live subtasks shows the share of completed direct subtasks as its progress, before checklist items (G14) and the manual value. Project and team progress stay G11.

**Subtask routes (P2-09):** `GET tasks/{task}/subtasks` (the fragment) and `POST tasks/{task}/subtasks` (`title`, optional `due_date`; project, status and priority come from the parent). `TaskPolicy::addSubtask` returns the reason (viewer, archive, or "Subtasks go three levels deep at most…"). A parent chosen through `tasks.store` or `tasks.update` is checked for the same depth, counting the levels below the task being moved.

**Watching (P2-12, G21):** the creator and the assignees are watchers by default, and removing an assignment does not remove the watch. Everyone who can see a task can watch it and can remove only their own watch. Leaving or being removed from a team removes the person's watches on that team's project tasks, like their assignments (Q18). Watchers get the G20 notifications of assignees, and only while they can see the task. The details dialog lists the watchers who can still see the task, and the user's own state. A watch row can outlive the right to see the task (an independent task after unassigning, a moved task): that person is not listed and gets nothing. **Routes:** `GET tasks/{task}/watchers` (the fragment), `POST` and `DELETE tasks/{task}/watch`, all through the visibility scope (404 for non-members). `TaskPolicy::watch` returns the denial reason. An assignee who unwatches still gets notifications, because assignees are recipients in their own right (G20).

**Activity (P2-10, G19, narrowed by G43):** an entry is visible to its author, and to anyone who can see its team, its project and its task (the visibility scopes). G43 comes first, for the author too: an entry linked to a project, or to a task of a project, shows only to people who currently have access to that project (G42), and an entry linked to a team only shows only to current members of that team. A hidden entry is not deleted. An entry on a personal task, which has no team or project, shows only to the task's creator and assignees. A removed member stops seeing the team's entries, their own included. Filters by team and project use the same scopes, so a team the user cannot see answers 404. Nothing on the page can be edited.

**Notifications (P2-11, G20):** everyone reads and clears only their own notifications; no permission applies. A notification link (`GET notifications/{id}/open`) opens what it is about and marks it read. G52: a notification that names a team, project or task the user can no longer see is not listed in the bell or on the notifications page (the stored row is kept), and opening it sends the user back to the notifications page with a short message, never a 404 page. A pending invitation to the user stays listed. Routes: `GET notifications/{id}/open`, `PATCH notifications/{id}/read`, `POST notifications/read-all`; another user's id is 404. Task notifications go to assignees and watchers who can see the task at the moment of sending, never to the person who acted, and not at all while the project or its team is archived.

**Activity page (P2-10):** `GET /dashboard/activity` with optional `team_id`, `project_id` and `type` (task, comment, project, team, member, invitation). Visibility is `ActivityService::queryForUser`. A team or project the user cannot see answers 404, an unknown type is a validation error. Writing an entry does not keep it visible: after leaving or removal from a team, the author no longer sees their entries of that team, its projects or their tasks (G43).

**Activity wording (G54):** field names in an entry read in plain words ("due date", "project"), from one mapping; the stored rows are not changed. A pending invitation stays visible to the person invited before they can see the team, on purpose.

**Search (P2-14):** `GET /dashboard/search?search=` for any verified user. Each group starts from that type's visibility scope, so there is no new permission:

| Search finds | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| Tasks, projects, teams and events the user can see (tasks and events of their own too), archived ones labelled | ✓ | ✓ | ✓ | ✓ | ✗ (no results) |

**Dashboard (P2-17):** every figure reads the visibility scope (`TaskService::queryForUser`), restricted to top-level, live tasks. The overdue figure and banner follow G26: open tasks due before the viewer's today (G29), never completed ones and not tasks due today. A user sees the tasks of the projects they can access, and the independent tasks they created or are assigned to (G42), exactly as on `/tasks`. No new permission.

**Progress (G14):** with checklist items a task's progress is the share of completed items, and the manual progress field is ignored. Without items the manual field is used. A checklist is part of its task: it follows the task into the Trash and comes back on restore, and an archived project or team refuses every checklist write (Q27).

## Rules every policy must keep

1. A team always has at least one owner. The last owner cannot leave, be demoted or be removed. Only the owner changes admins, and transferring ownership makes the old owner an admin. When other owners exist they keep their roles (Q22, G7).
2. A task's `project_id`, `parent_task_id` and assignees must belong to resources the actor can already use. Assignees must be members of the project (or of the team for independent tasks).
3. Invitations cannot grant a role higher than the inviter's. Only the owner invites admins. An invitation can be resent (new token, expiry reset) and admins can revoke a pending one (Q22, Q28).
4. Non-members always get 404, not 403, so ids do not leak.
5. Every ability is covered by a Pest test for each role.

### Rules added with Q18 to Q29

| Rule | Q | Roadmap |
|---|---|---|
| **Leave or removal:** all the person's project memberships in that team are removed and their task assignments in those projects are cancelled. The task creator is notified. The tasks stay | Q18 | P1-11 |
| **Subtasks** belong to the same project as their parent. Independent tasks follow the same rule | Q19 | P1-12 (done) |
| **Soft delete** of a parent soft-deletes its subtasks. Restoring the parent restores them together. A subtask deleted earlier stays deleted | Q20 | P1-12 (done) |
| **Moving a task** needs the actor to be a member of the target project. The UI warns, before saving, which assignees will lose their assignment (data: `tasks.move-preview`). Moving to no project needs no target right. Assignees who share a team with the actor keep their assignment, the others lose it with the same warning (G6) | Q21, G6 | P1-12 (done) |
| **Project of a task (G41):** the Create Task and Edit Task project list holds every project in the teams the user belongs to (Q29), read through `ProjectService::queryForUser`. A project where the user cannot add tasks (viewer role, or archived) is listed but disabled, with the reason in its label. A save keeps the current project unless the user picks another. A current project that is not in the list is shown read-only by name and kept. Choosing Independent needs the right to edit the task. A submitted project that differs from the stored one is refused with a message when the user cannot edit the task or cannot add tasks to it | G41 | B1 |
| **Admin management:** only the owner adds, removes or changes admins. Admins manage plain members only | Q22 | P1-13 (done) |
| **Progress (G11):** the progress of a project and of a team is `completed / total` of its **live top-level tasks** (not in the trash, no parent), rounded to a whole percent. Subtasks never count. Tasks have no archive state of their own, so today "archived tasks" means the tasks of an archived project: a team's progress leaves them out, while an archived project still shows its own frozen progress. No tasks gives 0%, never a division error. One calculation, `ProgressService`, feeds both pages | G11 | P2-01, P2-02 |
| **Workspace pages (P2-01, P2-02):** `GET teams/{team}` and `GET projects/{project}` (and their `dashboard/...` twins) are the real pages. Both resolve through the visibility scope, so a non-member gets 404. The team page lists the projects of `ProjectService::queryForUser` for that team, archived ones with a badge. The project page lists the live top-level tasks of `TaskService::queryForUser` grouped by status and the members with their effective role (`Project::roleFor`): a project role overrides and is shown as is, an inherited team role is marked "from team". New task, edit, delete, archive and New project are ability buttons with the policy reason when denied | Q3, Q26, Q29 | P2-01, P2-02 (done) |
| **Disabled control reason (walkthrough 12):** the reason is a tooltip (`role="tooltip"`, shown on hover or focus, above a fixed control), still tied to the button by `aria-describedby` and its `title`. It no longer sits in the row, so titles are not cut off | all | walkthrough 12 |
| **Comments (P2-05, G13):** `POST tasks/{task}/comments` (post and reply, `parent_id` for a reply), `PATCH` and `DELETE tasks/{task}/comments/{comment}`, `GET tasks/{task}/comments` (the fragment in the details dialog). `TaskPolicy::comment` now returns the reason (archive, not a member); `TaskCommentPolicy::update` is author-only, `delete` is the author, owner or admin of the project, or the creator of an independent task. Replies to replies and parents from another task are validation errors. Not built: notifications and mentions (P2-11) | all | P2-05 |
| **Project role overrides (P2-18, G12):** `PATCH` and `DELETE projects/{project}/members/{user}`. `ProjectPolicy::setMemberRole` and `removeMemberOverride` build on `manageMembers`. Denials: self ("You cannot change your own project role."), the project owner ("The project owner keeps the owner role."), a non-team person ("Only members of the team can be project members. Invite them to the team first." shown as a validation error), an admin touching an admin ("Only the project owner can set or change project admins."), archived project or team (Q27 reasons). The project owner is the creator (own `project_members` row) or the team owner. Removing an override of someone with none is a validation error | owner, admin | P2-18 |
| **Top-bar Create Task (walkthrough 7):** an ability button on every dashboard page. On a project page it is `ProjectPolicy::createTask` (viewer: "Viewers have read-only access. Ask an owner or admin for the Member role."; archived: the archive reason). Elsewhere it is `TaskPolicy::create` (open to everyone, independent tasks). Pages with a create dialog open it, every other page goes to `/tasks?create=1`. `controlsIn()` in tests ignores the top bar | viewer disabled on project pages | walkthrough 7 |
| **Navigation and small screens (G44), implemented:** every signed-in role has the same sidebar links, Calendar and Activity included; each page still shows only what that user may see. A signed-out visitor has no sidebar. Below 768 px the sidebar is hidden until the menu button in the top bar opens it; Escape, a click outside and choosing a link close it. The status menu of a board card opens inside the viewport and works with mouse, keyboard and touch; who may change a status does not change (G16) | all | G44 |
| **List status menu (G45), implemented:** in the list view the status menu opens above the rows below it, inside the viewport, and behaves as the board menu does (G44). Mouse, keyboard and touch can choose each option. Who may change a status does not change (G16) | all | G45 |
| **Status menu closing and placement (G46), implemented:** in the list and the board, an open status menu closes on a click outside it, Escape, choosing an option or tapping its button again, and when the page scrolls away from its row. Near the bottom of the screen it opens upward, fully on screen, and the round + button never covers it. On a short screen where neither side of the box around it has room, the menu opens against the window | all | G46 |
| **Board column add button (G56):** the "+" of a column opens the Create Task dialog with that column's status selected and creates nothing by itself. It follows the create-task rule of the page: a user who may not create a task gets it disabled with the reason | owner, admin, member | G56 |
| **Board add button position and return (G57), implemented:** the "+" sits in its column's header. A task created with it returns to the board; one created from the top bar or the Tasks list returns to the list view, as does any unknown origin. The origin only picks the view and grants nothing | owner, admin, member | G57 |
| **Wide content on small screens (G45), implemented:** below 768 px, Calendar, Reports and the Tasks table scroll sideways inside their own container; the page does not. The sidebar and top bar are as in G44, and the desktop layout does not change | all | G45 |
| **Dashboard scope (walkthrough 6):** counts, recent tasks and charts use `TaskService::queryForUser`, so they match `/tasks` for assigned, project and team tasks | all | walkthrough 6 |
| **Form input rules (walkthrough groups 1 and 2):** settings toggles are booleans (a checked box sends "on", an unchecked one sends 0) and are converted before validation. An empty task Progress means 0 (`StoreTaskRequest`, `TaskService::create`), and an empty progress on update keeps the stored value | n/a | walkthrough 1, 2 |
| **Member management (P2-03):** on the team page, `PATCH teams/{team}/members/{user}` (role), `DELETE` the same URL (remove), `POST teams/{team}/leave` and `POST teams/{team}/transfer-ownership`. Each asks `TeamPolicy` (`changeRole`, `removeMember`, `leave`, `transferOwnership`), which returns the reason for a denial. Archived teams refuse all four. Nobody acts on themself, the owner leaves only after a transfer, the owner role is only handed over by a transfer, the new role of a change is member, viewer or (owner only) admin. A person who is not in the team is 404. **No direct add route**: people join through invitations (P2-04, Q6). Nothing removes a person from a single project of the team (Q29) | Q5, Q18, Q22, Q29 | P2-03 (done) |
| **Demoted event creator (G23):** edit and delete of an event need the right to create it. A creator who is now a viewer of the team or project sees both controls disabled with the viewer reason. Owners, admins and personal events are unaffected | G23 | P2-13 (done) |
| **Handed-over tasks (G24):** account deletion adds the team owner as a watcher of every task it hands to them, trashed ones included. The deleted user's own watches are removed | G24 | P1-14, P2-12 (done) |
| **Overdue (G26):** an open task due before the viewer's today (G29). A task due today is not overdue and a completed one never is. One definition (`Task::overdueCondition`, `scopeOverdue`, `isOverdue`) feeds the dashboard figure and banner and the team report | G26 | P2-15, P2-17 (done) |
| **Task list and task rows (G27):** overdue means G26 everywhere. A row's due date is red only when the task is overdue, on the Tasks page (list, board, table) and the project page. The list's "Overdue" group holds the same tasks; a completed task with an earlier due date is listed under "Completed earlier". A task due today is in "Today" in the normal style | G27 | P2-08, P2-17 (done) |
| **Sign-in page links (G28):** `/terms` and `/privacy` are public, drafts for the owner to review. There is no support page or link yet (F38, planned) | guests | P3-02 (done) |
| **Timezone and theme (G29):** every user, whatever their role, changes only their own (the settings page has no user id). Dates and times are shown in the viewer's timezone, entered event times are read in it and stored as UTC (due dates are not moments, see G30), and "today" (overdue, the Tasks page groups, the calendar) is the viewer's. All day events and project dates are calendar dates and are not converted. Saving a date field unchanged keeps the stored moment, even from another timezone. Theme is light, dark or system (default) **Date format (G52):** every date reads like "Dec 30, 2026", every time uses the viewer's timezone, and no raw database value is printed. | all | P3-02 (done) |
| **Due dates (G30), implemented:** a calendar date with no time or timezone, the same day for every user. It is overdue (G26, G27) when it is before the viewer's today | all | P3-01 batch |
| **Account and security changes (G31), implemented:** everyone changes only their own password, 2FA and passkeys. Changing the password, enabling or disabling 2FA, removing a passkey and deleting the account each ask for the current password. Deleting the account follows the account deletion rules below, G24 included. Other pages wait for P3-06 | all | P3-01 |
| **Recovery codes (G44), implemented:** after confirming two-factor the user sees their own codes once, in a panel at the top of the Security page, with Copy and Download. Both use the codes already on the page and create none. No later request returns them, and no "Show recovery codes" action is offered | all | G44 |
| **Wrong passwords (G32), implemented:** 5 wrong attempts in 1 minute by one user from one IP, then a 60-second wait with a message, during which the right password is refused too. Sign-in, change password, enable 2FA, remove passkey, delete account. Another user is not affected | all | P3-06 batch |
| **Passkey sign-in (G34), implemented:** a user with a passkey signs in without the password, outside the wrong-password limit (G32; the package's own limit of 10 requests a minute applies). With two-factor on, a code is still asked for (G37). Email verification still applies afterwards | guests | P3-01 (done) |
| **Avatars (G35), implemented:** everyone adds, replaces and removes only their own (no route takes a user id). It is shown where that user already appears to others: team cards and member lists, project cards and pages, task lists, the task dialog and watcher lists. Who can fetch the file: see G39 | own: the user; see: whoever sees that person | P3-01 (done) |
| **Second factor after a passkey (G37), implemented:** with two-factor on and confirmed, a passkey sign-in signs nobody in and leads to Fortify's two-factor challenge; a valid code or recovery code signs in. The passkey never counts as the second factor. Without two-factor the passkey is enough | guests | P3-01 (done) |
| **Avatar access (G39, replaces G38), implemented:** the file is on the private disk and streamed from `GET /avatars/{random name}` with a private `Cache-Control`. It is served to its owner and to users who are now in a team with the owner, checked on every request. A guest, anyone else, an unknown name and a missing file get the same 404. One query decides it (`User::scopeAvatarVisibleTo`); an archived shared team still counts, since its members can still view it (G40). Removing someone from it needs a restore first (Q27), and access ends on the next request. `users.avatar_path` has no index on purpose (G40) | own: the user; others: current team mates, any role | P3-01 (done) |
| **Removed filter service (G36), implemented:** `TaskService::listForUser` is gone. The Tasks page filters the visibility scope itself, so who sees what is unchanged | all | P3-05 (done) |
| **Error pages and return (G33), implemented:** 404, 403, 419 and 500 pages with a way back. After sign-in the user returns to the page they asked for only if it is inside this app | all, guests | P3-03 |
| **Password for owner actions (G33), implemented:** transfer team ownership, delete a team, hard-delete a project (roles as above) and change the account email (yourself) also need the current password | as the action, then the password | P3-06 |
| **Checks order (G47, G48):** on every denied request the permission check runs first: 403 without the right, 404 for a non-member, before any field or password is validated. This covers owner actions, passkey removal, role changes, invitations, event edits, and creating a task, project, event, label or category | all | G47, G48 |
| **Saving an unassignment (G47), implemented:** deselecting every assignee and saving removes them. A save that is refused or fails changes nothing and says the assignees are unchanged. Who may assign does not change | as Assign / unassign | G47 |
| **No separate task, create or edit pages (P3-05):** tasks, projects and teams are created and edited in dialogs. The old GET URLs answer 404, and a team, project, task or event id that is not a number answers 404 | all | P3-05 (done) |
| **Text filters (P3-04):** the tasks, projects and teams list filters and the global search treat `%` and `_` as literal characters and ignore case, through `LikeSearch`. Filtering only narrows the visibility scope | all | P3-04 (done) |
| **Account deletion** (`UserService::deleteAccount`, no policy: it acts on the caller's own account, and the button is on the Settings, Account tab (P3-01)): blocked, with nothing changed, while the user is the only owner of a team with other members, archived or not, until they use `TeamService::transferOwnership`. Otherwise it needs the exact counts from `UserService::deletionImpact()` (`independent.tasks`, `independent.subtasks`, and `teams.<id>.tasks` / `.subtasks` for every team they own alone) and refuses missing, wrong or stale ones. Then: their independent tasks and those tasks' subtasks are deleted, trashed ones included. Tasks and projects they created inside team projects go to the team's owner. Their assignments are removed everywhere and the tasks stay. A team they own alone (G3) is archived and hard deleted through `TeamService::delete` with its own counts. Their task comments and activity log entries are kept and show "deleted user", the events and invitations they created in a team go to its owner (pending invitations stay pending), their personal events and task watchers are deleted (G9). Every other team is left, archived ones too, through `TeamService::detachForAccountDeletion` because `leave` is a refused write on an archived team (G8) | Q23, G3, G9 | P1-14 (done) |
| **Deleting teams and projects:** archive first. Hard delete is allowed only on an archived team or project and needs the exact numbers of tasks and subtasks, trashed ones included (`confirm_tasks`, `confirm_subtasks`). Tasks are never silently turned into independent tasks: `tasks.project_id` restricts deletes and the services delete the tasks first. **Screens (P2-16):** `POST teams|projects/{id}/archive` and `/restore` (owners and admins, existing abilities). Archive is one button on an active item, Restore replaces it on an archived one, and an archived banner on the page gives the reason and says who can restore. Hard delete opens one counted dialog for teams and projects: it reads the exact counts, trashed ones included, from the `deletion-impact` route, asks the user to type them, and sends `confirm_tasks` and `confirm_subtasks` (JSON). A stale count answers 422 and the dialog reloads the numbers. On an active item the delete control is disabled with "Archive it first", and that reason links to the Archive button. The team delete is owner-only, the project delete owner or admin | Q24, G8 | P1-15, P2-16 (done) |
| **Email change** resets verification and sends one new verification email, from the settings form and the Fortify profile action alike (`UserService::updateProfile`). Until the user verifies, the `verified` middleware redirects them to the verification notice. An unchanged email keeps verification | Q25 | P1-16 (done) |
| **UI:** controls the user cannot use are shown disabled with the reason, never hidden, except the team card's gear and the project workspace's Edit control (G49), which are left out. Non-members still get 404. One Blade component, `<x-ability-button ability="update" :model="$team">`, asks the policy (`Gate::inspect`). Allowed: the normal control. Denied: the same control with `disabled`, `aria-disabled`, a visible reason and `aria-describedby` pointing at it, and without its click handlers. The reason is the denial message of the policy result. All texts live in `App\Enums\DenialReason` (missing role, viewer read-only, owner only, creator only, members delete only their own tasks, team or project archived, team of the project archived, archive first, not archived, no team). When several rules fail the archive reason comes first, so it shows for every role (Q27). A list of records (`createProject` on all the user's teams) is allowed if any record allows it. Applied to edit and delete on team cards, project cards and task rows, to new project and to new task (`createTask` when the page is scoped to a project). The component is only rendered for records the user can load, so a non-member sees nothing and still gets 404 on the record. Archive, restore and hard delete are wired in P2-16 | Q26, Q27 | P1-17 (done) |
| **Auth pages, bell and toasts (G53):** the footer shows the current year, decoration stays behind the content, icon names are hidden until the icon font loads, auth pages do not scroll sideways at 390 or 1280 px, the bell menu is solid, icon-only buttons stay blank if the icon font never loads (accepted, G54), and a toast does not cover a page's heading or buttons | all | G53 |
| **Accessibility (G55):** visible labels are connected to their fields; dialogs have a role, a name and `aria-modal`, take focus, keep it, give it back and close on Escape; task cards open with Enter; icon-only buttons are named; status menus report `aria-expanded` | all | G55 |
| **Email (G58):** every email (invitation, verification, password reset, task notification) is queued on the database queue, tried three times 60 seconds apart, then kept in `failed_jobs`. A queue worker sends it; without one nothing is sent. Inviting or resending shows "Invitation queued.". Who may invite, and who is notified, do not change. Bell notifications are written at once | all | G58 |
| **Task dialog Delete (G59):** shown to everyone who can open the dialog; enabled only where `TaskPolicy::delete` allows, otherwise disabled with the policy's reason. The confirmation opens above the dialog, takes focus, and Escape closes only the confirmation. Below 480 px the header buttons sit under the project name. Edit and Delete have the same font size and weight, disabled too (G60) | per `TaskPolicy::delete` | G59, G60 |
| **Trash (P2-16):** `GET /trash` lists the soft-deleted tasks the user can see, newest deletion first. A subtask that was deleted with a parent still in the trash is not listed on its own: the parent shows how many subtasks come back with it. Each task has a restore control (`POST tasks/{task}/restore`, `TaskPolicy::restore`) that is disabled with the reason when it would be refused: project or team archived, parent in the trash, or not allowed to delete it. Restoring a subtask whose parent is still in the trash is refused (G10): restore the parent first. Restoring a parent restores only the subtasks the cascade deleted. A subtask deleted earlier stays in the trash and can be restored on its own once the parent is back | Q20, Q27 | P2-16 (done) |
| **Archived** teams and projects (and their tasks) are read-only for everyone. Owners and admins restore them. Every write ability is false for every role, reads stay allowed. A project in an archived team is frozen until the team is restored, and restoring the team keeps projects archived on their own archived | Q27 | P1-15 (done) |
| **Team floor:** a team member always has at least viewer access to every project in the team | Q29 | holds today (`Project::roleFor`), tested through the member routes in P2-03 |
