# Apex Task: Documentation

Apex Task is a Laravel to-do and task manager for individuals and groups (teams). These docs describe what the code does **today** and what it should do **next**.

Current test run, at commit `c122b09`: `php artisan test` passes on PostgreSQL (1864 tests, 8673 assertions) and on SQLite (1863 passed and 1 skipped, 8671 assertions). Where an earlier report and the code disagree, the code wins and the difference is noted in the relevant file.

## Index

| File | Purpose |
|---|---|
| [01-vision-and-scope.md](01-vision-and-scope.md) | Product, audience, use cases, v1 non-goals |
| [02-features.md](02-features.md) | Every feature: status, current state, target |
| [03-architecture.md](03-architecture.md) | Stack, layers, data flow, authorization now vs target |
| [04-roles-and-permissions.md](04-roles-and-permissions.md) | Permission matrix (proposed) |
| [05-data-model.md](05-data-model.md) | Tables, models, relations, used vs unused |
| [06-roadmap.md](06-roadmap.md) | Phased plan with IDs, dependencies, effort |
| [07-quality-and-delivery.md](07-quality-and-delivery.md) | Tests, Pint, PHPStan, CI, environments |
| [08-open-questions.md](08-open-questions.md) | Decisions the owner must make |
| [09-production-checklist.md](09-production-checklist.md) | What to set and check before the app goes online |

## Status labels

| Label | Meaning |
|---|---|
| **Done** | Works end to end and is covered by at least one passing test |
| **Partial** | Some of it works (backend, UI, or both), but it is untested, incomplete, or has a known defect |
| **UI mockup only** | Static Blade markup with no controller data. Looks finished but shows fixed sample content |
| **Planned** | Decided as a later feature; not started |
| **Missing** | Not implemented. A dependency may be installed, but there is no feature code |
| **Dead code** | Exists in the repo but nothing uses it, or it is broken and unreachable |
| **Removed** | Deleted from the repo on purpose |

## Status at a glance (39 items)

| Done | Partial | UI mockup only | Missing | Dead code | Removed | Planned |
|---|---|---|---|---|---|---|
| 22 | 10 | 0 | 2 | 1 | 3 | 1 |

Per-feature detail is in [02-features.md](02-features.md).

## Phase status

| Phase | Status, as in [06-roadmap.md](06-roadmap.md) |
|---|---|
| 1. Security and foundations | P1-01 to P1-10 complete (2026-12-20). P1-12 to P1-17 done. P1-11 has no "Done" mark there |
| 2. Replace mockups with real features | P2-01 to P2-18 done |
| 3. Polish | P3-01 to P3-06 done |
| 4. Quality and delivery | P4-01 to P4-06 done. P4-02 is recorded as not yet run on GitHub |

## Known disagreements with the preliminary report

| Report said | Code shows |
|---|---|
| "15 auth tests + 2 task tests" | 19 tests = 15 auth + 2 task + 2 Laravel example tests |
| Member dialogs have "no endpoints" | Team/project/task **edit and delete** dialogs post to real resource routes and work. Only **invite** (form has no action) and **remove member** (`DELETE teams/{id}/members/{id}`) have no route |
| `team.blade.php` possibly orphaned | Confirmed orphan. `resources/views/tasks/index.blade.php` is also unreferenced |
| Not mentioned | `task_labels` migration is a copy of `labels`, so `Task::labels()` cannot work (see 05) |
| Not mentioned | The `theme` setting is saved, but `layouts/app.blade.php` hardcodes `class="dark"` |
