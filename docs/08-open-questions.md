# 08. Open Questions

Decisions for the project owner. On 2026-12-20 the owner accepted **every recommendation below**, so each row is decided. "Blocks" lists the roadmap items that depended on it ([06](06-roadmap.md)).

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

## Interpretation notes (added during Phase 1)

| Topic | Reading applied in code |
|---|---|
| Q3 / Q17 "project member" | Effective membership: a `project_members` role if present, otherwise the team role. A team member is therefore a member of every project in the team unless a project role overrides it |
| Q8 | Phase 1 adds the `archive` and `delete` abilities (owner and admin archive, only the owner hard deletes). The archive/restore UI and the task-count confirmation ship with P2-16 |
| Q5 | Phase 1 adds the `leave` and `transferOwnership` abilities. The routes ship with P2-03 |
| Task creator who is a project viewer | Project role governs project tasks, so the creator cannot edit after being demoted to viewer. Creator rights apply in full only to independent tasks |
