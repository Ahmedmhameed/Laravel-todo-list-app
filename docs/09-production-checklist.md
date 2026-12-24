# 09. Production Checklist

Go through this before the app is reachable by anyone else. None of it is done for you.

## Must be set

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`. With `true`, error pages show stack traces and configuration.
- [ ] `APP_URL` is the real `https://` address. Passkeys are bound to its host and fail on any other.
- [ ] `APP_KEY` is set (`php artisan key:generate`) once, then kept and backed up. Changing it signs everyone out, makes stored two-factor secrets unreadable and breaks registered passkeys.
- [ ] PostgreSQL: `DB_CONNECTION=pgsql` with its own database and a user that is not a superuser. Backups are scheduled and a restore has been tried.
- [ ] `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, then `php artisan config:cache`, `route:cache` and `view:cache`.
- [ ] `storage/app/private` is kept and backed up: avatars are files there, served by the app to their owner and team mates only (G39), so no `storage:link` is needed. PHP's `upload_max_filesize` is at least 2M.
- [ ] Never run `php artisan db:seed`: the seeders create accounts whose password is `password`. `DemoSeeder` refuses to run in production; the others do not.

## Mail

- [ ] A mail provider is chosen and its `MAIL_*` values set. `MAIL_MAILER` stays `log` until then, so verification, password reset and invitation mails are only written to the log and nobody can finish signing up.
- [ ] `MAIL_FROM_ADDRESS` is an address you control.
- [ ] **A queue worker runs** (`php artisan queue:work`, kept alive by a process manager). Every email is queued (G58): **without a worker no mail is sent**, so nobody can verify their address or reset a password.
- [ ] `QUEUE_CONNECTION=database`.
- [ ] Failed sends are kept in `failed_jobs` after three tries. Look at them (`php artisan queue:failed`) and retry them after fixing the cause.

## Sessions, cookies and limits

- [ ] HTTPS only, with `SESSION_SECURE_COOKIE=true`. `SESSION_HTTP_ONLY` and `SESSION_SAME_SITE=lax` are the defaults; leave them.
- [ ] `SESSION_DRIVER=database` and `CACHE_STORE=database` (or Redis). Not `array` or `cookie` for the cache: the wrong-password counts live there.
- [ ] Rate limits (G32): 5 wrong passwords in a minute per user and IP, then a 60-second wait. **Behind a proxy or load balancer, configure trusted proxies first** (none are configured now). Otherwise every visitor has the proxy's IP, the limit is per account for everyone, and a stranger can lock a user out.

## Not built yet

- [ ] Scheduler for due-date reminders: deferred (G20). There are no scheduled jobs, so no cron entry is needed yet. The dashboard shows an overdue banner instead.
- [ ] Support (F38): there is no way in the app for a user to ask for help.

## Owner review

- [ ] The Terms and Privacy pages (G28) are drafts marked "Draft for owner review. Not legal advice." Review them, then remove the mark.

## Check after deploying

- [ ] `GET /up` answers 200.
- [ ] A missing address shows the app's 404 page without a stack trace.
- [ ] Registration sends a verification mail that arrives.
