# Prometrics Construction Hub

The official website and content management system for **Prometrics Construction Hub**, a Nigerian engineering and construction firm based in Sabo-Yaba, Lagos. The public site markets the company's services, projects, and equipment rentals; the built-in admin portal lets staff manage all of that content, receive inquiries, and control site settings without touching code.

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Frontend:** Blade templates, Tailwind CSS, Vite
- **Database:** SQLite (local development), MySQL/MariaDB (production)
- **Auth:** Laravel's session auth for the admin portal, Laravel Sanctum for the JSON API
- **Email delivery:** FormSubmit (no SMTP server required)

## Features

### Public site

| Page | Description |
| --- | --- |
| `/` | Home with hero, featured projects, services, team, and contact sections |
| `/about` | Company story and founder profile |
| `/services` | Active services pulled from the database |
| `/projects` | Paginated portfolio with detail pages and image galleries |
| `/rentals` | Equipment rental/hiring catalog with request form |
| `/calculators` | Live material estimators: concrete slab volume, structural steel weight, brick quantities |
| `/quote` | Structured quote request (project type, budget, timeline, location, services) |
| `/contact` | General inquiry form |
| `/sitemap.xml`, `/robots.txt` | Auto-generated; respect the section visibility settings |

All three forms validate input, store the inquiry in the database, and queue an asynchronous forward to a FormSubmit inbox (separate addresses for operations, quotes, and rentals). Forms are rate-limited (5/minute) and protected by honeypot spam fields.

### Admin portal (`/admin`)

- Dashboard with 7-day inquiry trend and classification charts
- CRUD for projects (with multi-image galleries), services, rental inventory, team members, testimonials
- Inquiry inbox (view/delete) — the database copy is the fallback if email delivery ever fails
- Page content editor, per-profile password change
- Per-page SEO manager (titles, descriptions, OG images)
- Audit log viewer with automatic daily pruning after 90 days
- Site settings: theme colors, hero copy, contact details, social links (rendered in the footer), navigation links, and section show/hide toggles that drive both the homepage and which pages appear in navigation/sitemap

### Roles

| Role | Access |
| --- | --- |
| Super Admin | Everything, including users, settings, SEO, audit logs |
| Operations Manager | Operational areas (projects, services, inquiries, inventory, content, team, testimonials) |
| Operator | No portal access yet — reserved for future staff-facing features |

The last Super Admin account cannot be deleted or demoted, not even by itself.

A Sanctum-protected JSON API under `/api/*` mirrors projects, services, team members, inquiries, and inventory (Super Admin only: users and site settings).

## Local Development

Requirements: PHP 8.3+, Composer, Node.js 20+.

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite   # SQLite is the default local database
php artisan migrate --seed

npm run dev                      # Vite dev server
php artisan serve                # http://127.0.0.1:8000
```

Or run everything at once with `composer dev` (server + queue worker + logs + Vite).

Log in at `/login` with a seeded or created admin account. Create one manually via `php artisan tinker`:

```php
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => 'secret123', // hashed automatically
    'role' => App\Models\User::ROLE_SUPER_ADMIN,
]);
```

> Seeders are idempotent — re-running `php artisan db:seed` will not duplicate records.

## Email Delivery (FormSubmit)

Form submissions are stored locally, then forwarded from a queued job (`App\Jobs\SendInquiryToFormSubmit`) to FormSubmit endpoints configured in `.env`:

```
FORMSUBMIT_OPERATIONS_ENDPOINT=https://formsubmit.co/operations@...
FORMSUBMIT_QUOTE_ENDPOINT=https://formsubmit.co/quote@...
FORMSUBMIT_RENTALS_ENDPOINT=https://formsubmit.co/rentals@...
```

Two operational notes:

1. **Queue worker required.** With the default `QUEUE_CONNECTION=database`, a worker must run for emails to go out: `php artisan queue:work` (supervise it in production). Failed deliveries retry with backoff and are logged.
2. **First-use confirmation.** FormSubmit requires confirming each receiving inbox once — send a real submission per endpoint and approve the confirmation email.

## Production Deployment (MySQL)

1. Point the web root at `public/`, serve over HTTPS.
2. In `.env`: set `APP_ENV=production`, `APP_DEBUG=false`, a strong `APP_KEY`, the HTTPS `APP_URL`, then switch the database block to MySQL:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=prometrics
   DB_USERNAME=prometrics_user
   DB_PASSWORD=<private password>
   ```

   The MySQL connection uses `utf8mb4` and strict mode by default; create the database and user first.

3. Build and migrate:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build       # or deploy public/build directly
   php artisan migrate --force
   php artisan storage:link
   php artisan optimize          # config, routes, views
   php artisan db:seed --force   # first deployment only
   ```

4. Run two long-lived processes (supervisor/systemd):
   - Queue worker: `php artisan queue:work` — delivers inquiry emails
   - Scheduler: `php artisan schedule:run` every minute (one cron line) — prunes audit logs

5. Before each release run the release checks below.

## Security Notes

Global middleware adds CSP, HSTS (over HTTPS), `X-Frame-Options`, `X-Content-Type-Options`, Referrer-Policy, Permissions-Policy, COOP/CORP headers, and strips `X-Powered-By`. Login and public forms are throttled. Uploads are MIME-restricted (no SVGs), CMS output is sanitized, API routes require Sanctum tokens plus role checks, and Super Admin APIs are additionally gated.

No application is "hack proof": keep credentials out of the repo, rotate any secret that was ever exposed, keep dependencies patched, configure backups and uptime monitoring, and alert on repeated login failures.

## Testing & Release Checks

```bash
php artisan test                          # feature suite (RBAC, forms, sitemap, security headers)
composer audit                            # PHP dependency advisories
npm audit --audit-level=moderate          # JS dependency advisories
npm run build                             # production asset build
php artisan route:list --except-vendor    # sanity-check registered routes
```

Run all of them before deploying. See `PCH_completion_security_report.md` for the history of the hardening work.
