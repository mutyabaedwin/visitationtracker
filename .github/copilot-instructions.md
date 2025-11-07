## Quick context for AI coding agents

- This is a small Laravel 8 application for managing residents and visitors. Key directories: `app/` (models, controllers, middleware), `routes/` (web.php), `database/` (migrations, factories, seeders), `resources/views/` (Blade templates), `tests/` (Feature & Unit tests).

## Important project-specific facts (do not assume otherwise)

- Admin authentication is simple and hard-coded via config values. Default admin credentials are in `config/app.php`:
  - `config('app.admin_user')` defaults to `env('ADMIN_USER','admin')`
  - `config('app.admin_pass')` defaults to `env('ADMIN_PASS','password')`
  Use those env keys or change `config/app.php` for production.

- Admin login logic is implemented in `app/Http/Controllers/AdminAuthController.php` and protected by the `EnsureAdmin` middleware (`app/Http/Middleware/EnsureAdmin.php`). Many routes use the `admin` middleware (see `routes/web.php` and `app/Http/Controllers/ResidentController.php`). Tests simulate admin by setting session key `is_admin` (example: `tests/Feature/ResidentCreationTest.php`).

- Database seeding: `database/seeders/DatabaseSeeder.php` currently contains placeholder code. `database/factories/UserFactory.php` uses the standard bcrypt hash value for the seed password (commented as `// password`). The test suite may rely on factories rather than explicit seeders.

## Developer workflows and useful commands

Use the standard Laravel / Composer commands. Notable scripts from `composer.json`:

- Install dependencies and set up env:

```powershell
composer install; if (-not (Test-Path .env)) { cp .env.example .env }; php artisan key:generate
```

- Run migrations and seed (if you add seeders):

```powershell
php artisan migrate
php artisan db:seed --class=Database\Seeders\DatabaseSeeder
```

- Run the test suite (phpunit is in dev deps):

```powershell
./vendor/bin/phpunit --testdox
```

Notes: Tests use `RefreshDatabase` and may call seeders when the test class sets `protected $seed = true` (see `tests/`). If seeds referenced in `DatabaseSeeder` are missing, `db:seed` will fail (logs show missing seeder classes). Prefer using factories for new data.

## Conventions and patterns to follow when editing code

- Admin gate: controllers that require admin actions either call `$this->middleware('admin')` in the constructor (see `ResidentController`) or rely on `session('is_admin')` being true. When writing or modifying features, prefer the middleware pattern over ad-hoc session checks.

- Auth/storage of admin state: it's session-based (no user table for admin). Tests emulate admin by calling `$this->withSession(['is_admin' => true])`—use the same approach in Feature tests.

- Seeders vs factories: Factories live under `database/factories/` and are the preferred way for creating test data. `DatabaseSeeder` is intentionally minimal; do not assume full application seed coverage exists.

- Blade views use `session('is_admin')` to toggle Admin UI elements (see `resources/views/layouts/app.blade.php`). When changing auth UX, update views accordingly.

## Integration points & external dependencies

- Database: standard Laravel DB connections configured in `config/database.php`. No external services are hardwired.
- Packages: Laravel framework and typical community packages listed in `composer.json` (e.g., `laravel/sanctum`, `guzzlehttp/guzzle`). When adding packages, update `composer.json` and run `composer install`.

## Examples to reference when coding

- Default admin check (controller): `app/Http/Controllers/AdminAuthController.php` lines where it compares `$request->username` / `$request->password` against `config('app.admin_user')` / `config('app.admin_pass')`.
- Middleware: `app/Http/Middleware/EnsureAdmin.php` uses `session('is_admin')` and redirects to `route('login')` if not set.
- Routes: `routes/web.php` shows which resident routes are protected by `admin` middleware and where admin auth routes (`login`, `logout`) live.

## Safety and surprising bits discovered in the repo

- Several seeders referenced in logs are missing or misnamed (look in `storage/logs/laravel.log`). Running `db:seed` may throw `Target class [Database\Seeders\X] does not exist` — prefer using factories in tests or ensure seeders exist and are properly namespaced and named.

## When in doubt

- Follow the existing session-based admin pattern. Prefer factories for test data. For anything touching authentication, update the tests in `tests/Feature/` to maintain coverage.

---
If any part of this guidance is unclear or you'd like more detail (example PRs, test examples, or expanded architecture notes), tell me which area to expand.
