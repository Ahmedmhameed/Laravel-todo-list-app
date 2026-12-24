# Apex Task

A to-do and task manager for individuals and teams, built with Laravel. It has teams with roles,
projects, tasks with subtasks, checklists, comments and watchers, a calendar, search,
notifications, team reports, and sign-in with two-factor authentication.

## Screenshots

[Dashboard](docs/screenshots/dashboard.png) ·
[Tasks](docs/screenshots/tasks.png) ·
[Task dialog](docs/screenshots/task-dialog.png) ·
[Calendar](docs/screenshots/calendar.png) ·
[Team reports](docs/screenshots/reports.png)

## Requirements

- PHP 8.4 with the `pdo_pgsql` and `pdo_sqlite` extensions
- Composer 2
- Node.js 20.19 or later (or 22.12 or later) and npm
- PostgreSQL (SQLite is used only by the default test run)

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
createdb todo_list              # then set the DB_* values in .env
php artisan migrate
npm install
npm run build
php artisan serve
```

Open the address `php artisan serve` prints, and set `APP_URL` to exactly that address.
`composer run dev` runs the server and Vite together while you work.

## Demo data

For a local look at the app, on an empty database:

```bash
php artisan db:seed --class=DemoSeeder
```

It creates a team, projects, tasks, comments and an event, and the accounts `owner@demo.example`,
`admin@demo.example` and `member@demo.example`, all with the password `password`. It refuses to
run when `APP_ENV` is `production`.

## Environment variables that matter

| Variable | Local value | Notes |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | Must match the address in the browser, or passkeys fail |
| `APP_DEBUG` | `true` | `false` anywhere public: it shows stack traces |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | `pgsql`, ... | The PostgreSQL database |
| `SESSION_DRIVER` | `database` | The table is created by the migrations |
| `MAIL_MAILER` | `log` | Mail, including verification links, is written to `storage/logs/laravel.log` |

## Production

Every email is queued, so a queue worker must run (`php artisan queue:work` under a process
manager): **without a worker no mail is sent**. This applies to a local install too
(`composer run dev` starts one). The full list, the failed-jobs commands included, is in
[docs/09-production-checklist.md](docs/09-production-checklist.md).

## Tests

```bash
php artisan test                 # SQLite, in memory

createdb todo_list_test          # PostgreSQL: use a throwaway database, the run wipes it
DB_CONNECTION=pgsql DB_DATABASE=todo_list_test php artisan test

vendor/bin/pint                  # code style
vendor/bin/phpstan analyse --memory-limit=1G
```

CI runs these on every push and pull request to `master`.

## Documentation

See [docs/](docs/README.md).
