# Prometrics Construction Hub - Completion and Security Report

Date: May 28, 2026

## Executive Summary

The project has been completed against the items listed in the status report and the follow-up requirement to keep FormSubmit for email receiving. I reviewed the report, scanned the Laravel project, fixed the bugs and security gaps I found, implemented the remaining feature work, upgraded vulnerable dependencies, and verified the site through automated tests, fresh-install checks, build checks, audits, route checks, and local HTTP smoke tests.

Important note: no website can be guaranteed "hack proof." The site is now materially hardened against common web risks, but production security also depends on hosting configuration, secret rotation, HTTPS, backups, monitoring, and ongoing updates.

## Original Report Assessment

The original status report was directionally correct, but it overstated completion. The listed "remaining" work was real, and I also found additional bugs/security issues not mentioned in the report:

- Super Admin-only pages were not fully restricted.
- API CRUD routes were publicly reachable before hardening.
- Some resource routes pointed to missing controller methods.
- Some API responses returned invalid status code `211`.
- Public diagnostic files existed in `public/`.
- Deployment helper scripts contained hardcoded credentials.
- Site image paths mixed `storage/` uploads and `public/images/` seed assets, causing broken previews in some areas.
- Form handling needed stronger validation, throttling, and spam protection.
- Seeders were not fully idempotent.
- Admin/user-management paths needed last-Super-Admin protection.
- Dependency audits found Symfony security advisories in the locked PHP packages.

## Completed Report Items

- RBAC: Super Admin-only areas now cover users, audit logs, SEO, settings, and global setting toggles. Operations Manager can use allowed operational areas but gets 403 on restricted areas.
- Per-page SEO: Added `seo_metas`, page definitions, admin controls, OG image uploads, and frontend meta resolution.
- Calculators: Added working concrete, structural steel, and brick estimators with live calculations.
- FormSubmit email receiving: Contact, quote, and rental forms validate locally, save inquiries in the database, and send server-side submissions to FormSubmit endpoints.
- Project galleries: Added `project_images`, multi-upload admin UI, deletion support, and gallery rendering on project detail pages.
- Dashboard charts: Replaced static mock sections with inquiry trend and inquiry classification data.
- Audit pruning: Added `audit-logs:prune --days=90` and scheduled daily pruning.

## Security Work Completed

- Added global security headers: CSP, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, Permissions-Policy, COOP, CORP, and HSTS when served over HTTPS.
- Removed `X-Powered-By` from app responses where PHP allows it.
- Added rate limiting to login and public inquiry forms.
- Added honeypot spam fields to contact, quote, and rental forms.
- Protected API routes with Sanctum authentication and role middleware.
- Restricted Super Admin APIs for users and site settings.
- Prevented deleting yourself through the Super Admin API.
- Prevented deleting or demoting the last Super Admin.
- Sanitized CMS content output and restricted service icons to a safe whitelist.
- Disallowed SVG uploads in sensitive image upload paths.
- Tightened upload MIME/type validation for admin media.
- Replaced mass assignment settings updates with allowlisted validation.
- Removed local public diagnostic files.
- Removed hardcoded deployment credentials from helper scripts and switched them to environment variables.
- Upgraded vulnerable Symfony dependencies; Composer audit is now clean.
- Confirmed npm audit has zero moderate-or-higher vulnerabilities.

## FormSubmit Configuration

The app keeps FormSubmit as requested. Current default endpoints are:

- Contact/general: `https://formsubmit.co/operations@prometricsconstructionhub.com`
- Quote: `https://formsubmit.co/quote@prometricsconstructionhub.com`
- Rentals: `https://formsubmit.co/rentals@prometricsconstructionhub.com`

These can be overridden in `.env`:

- `FORMSUBMIT_OPERATIONS_ENDPOINT`
- `FORMSUBMIT_QUOTE_ENDPOINT`
- `FORMSUBMIT_RENTALS_ENDPOINT`

Production note: FormSubmit usually requires first-time email confirmation for each receiving inbox. That must be accepted from the real mailbox side.

## Verification Results

Passed checks:

- `php artisan test`: 14 tests passed, 60 assertions.
- PHP lint: 131 PHP files passed.
- `php artisan view:cache`: Blade templates compiled successfully.
- `php artisan config:cache` then clear: passed.
- Fresh install check on temporary SQLite DB: migrations and seeders passed.
- Repeat seeding check: passed without duplicate seeded records.
- `php artisan route:list --except-vendor`: 101 app routes loaded successfully.
- `php artisan migrate:status`: all project migrations are applied locally.
- `composer validate --no-check-publish`: passed.
- `composer audit`: no security advisories found.
- `npm audit --audit-level=moderate`: found 0 vulnerabilities.
- `npm run build`: production build succeeded.
- Local HTTP smoke tests for `/`, `/about`, `/services`, `/projects`, `/rentals`, `/calculators`, `/contact`, `/quote`, and `/login`: all returned 200 with no broken local image assets detected.
- Unauthenticated JSON API check: `/api/projects` returns 401.
- Security header check: core security headers are present and `X-Powered-By` is absent.
- `/test.php`: returns 404.

Browser note: interactive browser checks were completed earlier for public pages, calculator modes, and RBAC. Later screenshot capture became unavailable in the in-app browser pane, so final visual evidence was replaced by HTTP asset checks and compiled view checks.

## Recommendations

1. Rotate credentials immediately.
   A live-looking deployment password existed in local helper scripts before cleanup. Even though it has been removed from the project, rotate the related FTP/SFTP/hosting password.

2. Confirm FormSubmit inboxes.
   Send one real production submission for contact, quote, and rentals, then approve any FormSubmit confirmation emails.

3. Production `.env`.
   Use `APP_ENV=production`, `APP_DEBUG=false`, a strong `APP_KEY`, HTTPS `APP_URL`, and private database credentials.

4. Enable HTTPS and server hardening.
   Run behind HTTPS, set `expose_php=Off`, deny direct access to dotfiles/config files, and ensure only `public/` is web-root accessible.

5. Run Laravel scheduler.
   Add the scheduler cron so audit pruning runs: `php artisan schedule:run` every minute.

6. Add MFA later.
   Role checks are now stronger, but MFA for admin login would be a valuable next security layer.

7. Keep audits in the release process.
   Run `composer audit`, `npm audit --audit-level=moderate`, `php artisan test`, and `npm run build` before every deployment.

8. Backups and monitoring.
   Configure automated database/file backups, uptime monitoring, and log alerts for repeated login failures or FormSubmit delivery errors.

## Deployment Checklist

- Upload changed files.
- Run `composer install --no-dev --optimize-autoloader`.
- Run `npm ci` and `npm run build` if building on the server, or deploy the built `public/build` assets.
- Run `php artisan migrate --force`.
- Run `php artisan storage:link`.
- Run `php artisan optimize:clear`.
- Confirm `public/test.php` is absent on the server.
- Confirm FormSubmit inbox activation.
- Rotate any exposed old deployment credentials.
