# 04. Roles and Permissions

**Status: decided 2026-12-20** (all recommendations in [08-open-questions.md](08-open-questions.md) accepted). Enforced by `TeamPolicy`, `ProjectPolicy` and `TaskPolicy` once Phase 1 is complete (see [06](06-roadmap.md)). Until then see [03](03-architecture.md) for current behaviour.

## Current behaviour (verified)

| Actor | Can do today |
|---|---|
| Any logged-in user | Create a team. Create a project in **any** team. Create tasks and attach them to any existing project or parent task |
| Anyone who can *see* a record (owner, assignee, team or project member, any role) | View, update and delete it, by direct request. Only the UI hides buttons |
| Non-member | Gets 404 when loading a record by id (visibility scope works) |

## Role definitions

| Role | Scope | Source |
|---|---|---|
| Owner | Team, project | `team_members.role = owner`, `teams.owner_id`. Project owner is the creator |
| Admin | Team, project | role column |
| Member | Team, project | role column |
| Viewer | Team, project | role column (read-only) |
| Assignee | Task | row in `task_assignments` |
| Creator | Task | `tasks.user_id` |
| Non-member | none | no row |

Team role is the default on every project in the team. A project role **overrides** it, whether it raises or narrows it (Q3).

## Team permissions

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| View team and members | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit name, description, color | ✓ | ✓ | ✗ | ✗ | ✗ |
| Delete team | ✓ | ✗ | ✗ | ✗ | ✗ |
| Invite members | ✓ | ✓ | ✗ | ✗ | ✗ |
| Change roles | ✓ | ✓ (not owners) | ✗ | ✗ | ✗ |
| Remove a member | ✓ | ✓ (not owners) | ✗ | ✗ | ✗ |
| Leave team | ✗ (transfer first) | ✓ | ✓ | ✓ | n/a |
| Create project in team | ✓ | ✓ | ✓ | ✗ | ✗ |
| Transfer ownership | ✓ | ✗ | ✗ | ✗ | ✗ |

## Project permissions

| Action | Owner | Admin | Member | Viewer | Non-member |
|---|---|---|---|---|---|
| View project, tasks, activity | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit project details, status | ✓ | ✓ | ✗ | ✗ | ✗ |
| Archive / restore | ✓ | ✓ | ✗ | ✗ | ✗ |
| Delete project | ✓ | ✗ | ✗ | ✗ | ✗ |
| Manage project members | ✓ | ✓ | ✗ | ✗ | ✗ |
| Create tasks (creator must hold at least Member) | ✓ | ✓ | ✓ | ✗ | ✗ |

## Task permissions

| Action | Project owner/admin | Project member | Viewer | Assignee | Creator | Non-member |
|---|---|---|---|---|---|---|
| View | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Edit all fields | ✓ | ✓ | ✗ | ✗ | ✓ (independent tasks; on project tasks the role decides) | ✗ |
| Change status / progress only | ✓ | ✓ | ✗ | ✓ | ✓ | ✗ |
| Assign / unassign | ✓ | ✓ | ✗ | ✗ | ✓ | ✗ |
| Delete | ✓ (any task) | own tasks only | ✗ | ✗ | ✓ (independent tasks) | ✗ |
| Comment | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |
| Watch | ✓ | ✓ | ✓ | ✓ | ✓ | ✗ |

**Independent tasks (no project):** only the creator and assignees can see them. The creator has full rights. Assignees change status and progress only, comment and watch (Q1).

## Rules every policy must keep

1. A team always has at least one owner. The last owner cannot leave, be demoted or be removed.
2. A task's `project_id`, `parent_task_id` and assignees must belong to resources the actor can already use. Assignees must be members of the project (or of the team for independent tasks).
3. Invitations cannot grant a role higher than the inviter's.
4. Non-members always get 404, not 403, so ids do not leak.
5. Every ability is covered by a Pest test for each role.
