# AGENTS.md

## Project
- Laravel 12 (PHP `^8.2`) app (Laragon/Windows workspace) using Breeze-style auth, Blade, Tailwind, Alpine, and Vite.
- Domain: school fee/finance app ("Sikela") with `admin` and `siswa` areas.

## Commands (run from repo root)
- Install/setup: `composer install`; `npm install`; copy `.env.example` to `.env` if needed; `php artisan key:generate`; `php artisan migrate`.
- Dev: `composer dev` (runs `php artisan serve`, `php artisan queue:listen --tries=1`, `php artisan pail --timeout=0`, and `npm run dev` via `concurrently`). Or run `php artisan serve` and `npm run dev` separately.
- Frontend build: `npm run build`.
- Tests: `php artisan test` (PHPUnit; suites in `tests/Unit` and `tests/Feature`).
- Single test examples: `php artisan test tests/Feature/Auth/AuthenticationTest.php`; `php artisan test --filter=test_users_can_authenticate_using_the_login_screen`.
- Formatting: `vendor\bin\pint` (Laravel Pint is installed; no `pint.json` in repo).

## Structure / conventions
- Routes: `routes/web.php` (app) and `routes/auth.php` (Breeze auth). Route names are prefixed by group (`admin.*`, `siswa.*`).
- Controllers: `app/Http/Controllers/admin/*` uses lowercase `admin` namespace/folder; `app/Http/Controllers/Siswa/*` uses capitalized `Siswa`. Follow existing casing when adding files.
- Views: page views live under `resources/views/pages/{admin,siswa}/...`; layouts under `resources/views/layouts/{admin,siswa}/...`; shared Blade components under `resources/views/components/`.
- Domain models are Indonesian-named (`Siswa`, `Guru`, `Kelas`, `TingkatKelas`, `TransaksiSpp`, etc.); preserve existing naming.

## Gotchas
- Before editing/running, check for unresolved merge-conflict markers (`<<<<<<<` / `=======` / `>>>>>>>`); they may exist in model files (seen in `app/Models/Siswa.php`, `TransaksiSpp.php`, `ChatbotLog.php`, `ChatbotKnowledge.php`).
- `routes/web.php` is the source of truth but currently inconsistent: duplicate `/` route, admin routes are only behind `auth` (no role/permission middleware), and the `siswa` group has no `auth` middleware. Do not assume authorization is enforced.
- View path inconsistencies exist: admin dashboard route renders `pages.admin.dashboard`, while `app/Http/Controllers/admin/DashboardController.php` returns `admin.dashboard`. Verify actual view paths before wiring routes/controllers.
- Breeze scaffold tests remain under `tests/Feature/Auth/*` and some expectations may be stale versus current routing (e.g., test expects route name `dashboard`; current admin dashboard route name is `admin.dashboard`). Confirm intent before changing app behavior for tests.
- `.env.example` defaults to SQLite; `phpunit.xml` forces array/sync/mail testing drivers but DB connection env lines are commented out. Be explicit about DB setup when writing/running DB-dependent tests.
- This workspace may contain user changes; inspect `git status` before reverting or overwriting files.
