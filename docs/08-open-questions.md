# 08. Open Questions

Decisions for the project owner. On 2026-12-20 the owner accepted **every recommendation in Q1 to Q17**. Q18 to Q29 (scenario rules) were decided directly: for those rows the Options column says "Decided" and the Recommendation column holds the decision. Every row is decided. "Blocks" lists the roadmap items that depended on it ([06](06-roadmap.md)).

| # | Question | Options | Recommendation | Blocks | Decision |
|---|---|---|---|---|---|
| Q1 | What may an **assignee** do on a task? | A) status/progress only. B) edit all fields. C) edit and delete | A. Assignees update status and progress, comment and watch. Only members and above edit fields | P1-03, P1-05 | **Decided 2026-12-20**: recommendation accepted |
| Q1b | Can a task have several assignees, or one? | Many (current UI) or one | Many. Keep `task_assignments`, drop `assignee_id` | P1-10 | **Decided 2026-12-20**: recommendation accepted |
| Q2 | Can a **member** delete tasks they did not create? | Yes / only own / no | Only own. Admin and owner delete any | P1-03 | **Decided 2026-12-20**: recommendation accepted |
| Q3 | How do team and project roles interact? | A) team role applies to all projects. B) project role independent. C) project role overrides | C. The team role is the default, a project role can raise or narrow it | P1-03 | **Decided 2026-12-20**: recommendation accepted |
| Q4 | **Default database** for dev, test and prod? | SQLite / PostgreSQL / MySQL | PostgreSQL in prod and CI. SQLite allowed locally only if tests pass on both | P1-02, P1-09 | **Decided 2026-12-20**: recommendation accepted |
| Q5 | Can members **leave a team**? What if the last owner leaves? | Anyone / non-owners / nobody | Non-owners can leave. An owner must transfer ownership or delete the team | P1-03, P2-03 | **Decided 2026-12-20**: recommendation accepted |
| Q6 | **Invitation rules**: who can invite, which roles, expiry, existing vs new users? | | Owner and admin invite. Roles up to the inviter's own. Expire after 7 days. Existing users see it in the app, new users register first. Single use, token hashed | P2-04 | **Decided 2026-12-20**: recommendation accepted |
| Q7 | Must invited email match the account email on accept? | Yes / no | Yes | P2-04 | **Decided 2026-12-20**: recommendation accepted |
| Q8 | What happens to tasks when a **project or team is deleted**? | Orphan to personal (today) / soft delete with project / block delete | Archive instead of delete. Hard delete removes its tasks, with a confirmation that states the count | P2-16, P1-03 | **Decided 2026-12-20**: recommendation accepted |
| Q9 | Are **categories** global or per team? | Global (today) / team / user | Team scoped, with a seeded default set | P2-07 | **Decided 2026-12-20**: recommendation accepted |
| Q10 | Can **viewers** comment? | Yes / no | Yes | P2-05 | **Decided 2026-12-20**: recommendation accepted |
| Q11 | Should unverified users be blocked from the app? | Block / allow with banner | Block (`verified` middleware) | P1-07 | **Decided 2026-12-20**: recommendation accepted |
| Q12 | Is **2FA/passkey** optional or required for team owners? | Optional / required | Optional for v1 | P3-01 | **Decided 2026-12-20**: recommendation accepted |
| Q13 | Is a **personal team** (`is_personal`) created per user? | Yes / no (independent tasks only) | No. Independent tasks already cover personal use. Drop `is_personal` or define it | P2-02, P3-05 | **Decided 2026-12-20**: recommendation accepted |
| Q14 | Keep or drop **saved filters** and **notification settings**? | Implement / drop | Drop notification settings (use `user_settings`). Implement saved filters later | P3-05 | **Decided 2026-12-20**: recommendation accepted |
| Q15 | Are **API, real-time and AI** in v1? | In / out | Out. Remove unused packages or leave them documented (changing dependencies needs approval) | P4 | **Decided 2026-12-20**: recommendation accepted |
| Q16 | Which **languages and timezones** are supported? | English only / multi | English, store timezone and apply it to due dates | P3-02 | **Decided 2026-12-20**: recommendation accepted |
| Q17 | Do **project tasks** require the creator to be a project member? | Yes / no | Yes (enforced in `StoreTaskRequest`) | P1-05 | **Decided 2026-12-20**: recommendation accepted |
| Q18 | What happens to a person's work when they **leave or are removed** from a team? | Decided | Remove all their project memberships in that team and cancel their task assignments in those projects. Notify the task creator. The tasks stay. | P1-11, P2-03, P2-11 | **Decided 2026-12-20** |
| Q19 | Which project may a **subtask** belong to? | Decided | Always the same project as its parent. Independent tasks follow the same rule: the subtasks of an independent task are independent. | P1-12 | **Decided 2026-12-20** |
| Q20 | What happens to **subtasks** when a parent task is soft-deleted or restored? | Decided | Soft-deleting a parent soft-deletes its subtasks too. Restoring the parent brings them back together. | P1-12, P2-16 | **Decided 2026-12-20** |
| Q21 | What is required to **move a task** to another project? | Decided | The actor must be a member of the target project. Before saving, show a warning that lists the assignees who will lose their assignment. | P1-12, P2-08 | **Decided 2026-12-20** |
| Q22 | Who manages **admins**, and what does an admin manage? | Decided | Only the owner can add, remove or change admins. Admins manage plain members only (members and viewers). Transferring ownership makes the old owner an admin. | P1-13, P2-03 | **Decided 2026-12-20** |
| Q23 | What happens when a **user account is deleted**? | Decided | If they are the only owner of a team that has other members, block deletion until ownership is transferred. Tasks they created inside team projects are reassigned to the team owner, not deleted. Their independent tasks are listed in the confirmation and then deleted. Their assignments are removed. | P1-14, P3-01 | **Decided 2026-12-20** |
| Q24 | How are **teams and projects deleted**? | Decided | Archive is the default. Hard delete requires a confirmation that shows the number of tasks and subtasks. Tasks are never silently turned into independent tasks. | P1-15, P2-16 | **Decided 2026-12-20** |
| Q25 | What happens when a user **changes their email address**? | Decided | Verification is reset and a new verification email is sent. | P1-16, P3-01 | **Decided 2026-12-20** |
| Q26 | How does the UI treat **actions the user cannot perform**? | Decided | Controls the user cannot use are shown disabled with the reason. They are not hidden. Non-members still get 404. | P1-17, P2-01, P2-02 | **Decided 2026-12-20** |
| Q27 | Can **archived** projects and teams be changed? | Decided | Archived projects and teams are read-only for everyone. Owners and admins can restore them. | P1-15, P2-16 | **Decided 2026-12-20** |
| Q28 | How do **invitations** get resent or withdrawn? | Decided | An invitation can be resent, which creates a new token and resets the expiry. Admins can revoke a pending invitation. | P2-04 | **Decided 2026-12-20** |
| Q29 | Can a team member be kept out of a project in their team? | Decided | No. A team member always has at least viewer access to every project in that team. v1 has no per-project exclusion. Private projects are a later release. | P1-03 (already so), P2-01, P2-02 | **Decided 2026-12-20** |

## Interpretation notes (added during Phase 1)

| Topic | Reading applied in code |
|---|---|
| Q3 / Q17 "project member" | Effective membership: a `project_members` role if present, otherwise the team role. A team member is therefore a member of every project in the team unless a project role overrides it |
| Q8 | Phase 1 added the `archive` and `delete` abilities (owner and admin archive, only the owner hard deletes). **Superseded by Q24**: archive-first deletion with a counted confirmation, and tasks are never silently turned into independent tasks (P1-15 changed the `tasks.project_id` foreign key to RESTRICT). Project hard delete is now also open to admins (G8) |
| Q5 | Phase 1 adds the `leave` and `transferOwnership` abilities. The routes ship with P2-03 |
| Task creator who is a project viewer | Project role governs project tasks, so the creator cannot edit after being demoted to viewer. Creator rights apply in full only to independent tasks |

## Follow-up readings for Q18 to Q29 (G1 to G11)

These fall out of Q18 to Q29 but the decisions do not state them. The owner accepted G1 to G5 exactly as written on 2026-12-20. G6 to G8 were added and decided the same day. G9, G10 and G11 were decided on 2026-12-21.

| # | Gap | Decision | Affects | Status |
|---|---|---|---|---|
| G1 | Q21: which assignees "lose their assignment" on a move? | Assignees who are not members of the target project (a team member counts, Q29). Members of both keep their assignment | P1-12 | **Decided 2026-12-20** |
| G2 | Q19 and Q21 together: moving a parent task that has subtasks | The subtasks move with the parent, and the warning also lists their assignees | P1-12 | **Decided 2026-12-20** |
| G3 | Q23: a leaving owner of a team with no other members | Not blocked. The team is archived-then-deleted with the same counted confirmation as Q24 | P1-14 | **Decided 2026-12-20** |
| G4 | Q28: who may resend an invitation | Same people who may invite: owner and admin (admins only for member and viewer roles, Q22) | P2-04 | **Decided 2026-12-20** |
| G5 | Q18: removal from a team while the person owns tasks they created in its projects | Tasks stay and keep their creator. Only memberships and assignments are cancelled | P1-11 | **Decided 2026-12-20** |
| G6 | Q21: a task moves to no project (becomes independent) | The actor needs no target right. Assignees who share a team with the actor keep their assignment. The others lose it, with the same pre-save warning as Q21 | P1-12 | **Decided 2026-12-20** |
| G7 | Q22: ownership transfers while the team has other owners | The old owner becomes an admin. The other owners keep their roles, and `teams.owner_id` moves to the new owner. The team keeps at least one owner | P1-13 | **Decided 2026-12-20** |
| G8 | Q24: when may a team or project be hard deleted? | Only while archived (archive first), never while active. Team: owner only. Project: owner and admin. Both need the counted confirmation. Q8 had the project delete as owner-only. This replaces it | P1-15 | **Decided 2026-12-20** |
| G9 | Q23: what happens to the other records a deleted user created? | Task comments are kept and show their author as "deleted user" (`task_comments.user_id` is nullable, `SET NULL`). Activity log entries are kept the same way (`activity_logs.user_id` `SET NULL`). Events (`created_by`) and invitations (`invited_by`) of a team are reassigned to the team owner, and pending invitations stay pending. Personal events, which belong to no team, go with the user. Task watchers are deleted with the user | P1-14 | **Decided 2026-12-21** |
| G10 | Q20: restoring a subtask whose parent is still in the trash | Refused. The parent must be restored first, which brings back the subtasks the cascade deleted. A subtask deleted earlier stays in the trash and can be restored on its own once the parent is back | P2-16 | **Decided 2026-12-21** |
| G11 | What is the **progress** of a project and of a team? | The share of completed live top-level tasks. Subtasks are excluded. Archived tasks and trashed tasks are excluded. A team with no tasks shows 0%, not an error | P2-01, P2-02 | **Decided 2026-12-21** |
| G12 | Which roles can a **project role** be, and who sets them? | A project role can be admin, member or viewer. The owner role is not assignable at project level: the creator keeps it (their own `project_members` row), and the team owner is owner everywhere. A project role is an override on the team default (Q3) that can narrow a team member to viewer and never below (Q29). Only team members can be project members. Owner and admin of the project manage them, but only the project owner sets or changes a project admin. Nobody changes their own role or the owner's | P2-18 | **Decided 2026-12-22** |
| G13 | Q10: who can post, edit and delete **task comments**? | Viewers can comment (Q10), and so can members, admins and owners. Assignees and watchers can comment on any task they can see. The author edits and deletes their own comment. Owner and admin can delete any comment on a project task in their project. Nobody edits or deletes someone else's comment otherwise. A reply is a comment whose parent is a comment on the same task, one level deep: a reply to a reply is refused. Comments on a task of an archived project or team are read-only (Q27). An independent task takes comments from its creator and assignees only. A deleted author shows as "deleted user" (G9) | P2-05 | **Decided 2026-12-22** |
