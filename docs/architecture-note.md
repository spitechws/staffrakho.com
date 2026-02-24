# StaffRakho Architecture Note

_Last updated: 2026-02-24_

## 1) System Overview

StaffRakho is a Laravel monolith that serves three user surfaces:

- Public + authentication web pages
- Authenticated web app for employer/job-seeker workflows
- REST-style API (mobile/client integrations)
- Admin dashboard for content and operations

Primary stack:

- Backend: Laravel 10, PHP 8.1+
- Auth: Laravel Auth (web), Sanctum (API), Socialite (Google)
- Frontend build: Vite (+ Vue 3 + Bootstrap), with legacy Mix dependency still present
- Infra: Docker (app + nginx), GitHub Actions CI/CD to GHCR and VPS deploy

## 2) Entry Points and Runtime

- HTTP entry: `public/index.php`
- Console entry: `artisan`
- App bootstrap: `bootstrap/app.php`
- HTTP middleware orchestration: `app/Http/Kernel.php`
- Route loading: `app/Providers/RouteServiceProvider.php`

## 3) Route Surfaces

Route files are all loaded by `RouteServiceProvider`:

- `routes/guest.php`: landing pages, registration, OTP flows, social auth callbacks
- `routes/web.php`: authenticated web routes for common/employer/seeker flows
- `routes/admin.php`: dashboard routes under `/dashboard`, admin middleware
- `routes/api.php`: API v1-style endpoints under `/api`, mostly `auth:sanctum`

## 4) High-Level Request Flow

### Web (session-based)

1. Request enters `web` middleware group.
2. Session/auth guards and custom role middleware enforce access.
3. Controllers in `App\Http\Controllers\*` execute use-case logic.
4. Models/services/helpers assemble data.
5. Blade views render or redirects/flash responses return.

### API (token-based)

1. Request enters `api` middleware group and `/api` prefix.
2. Open auth endpoints handle login/register/OTP.
3. Protected endpoints require Sanctum token (`auth:sanctum`).
4. API controllers return JSON via shared response helpers.

## 5) Core Domain Modules

Main entities (selected):

- Identity/roles: User, Role, role_user
- Employer side: Company, Job, Applications
- Seeker side: Profile, JobExperience, Family, Favorite, VisitedJobs
- Messaging: MessageChannel, Message, JobMessage, Chat
- Discovery/engagement: Category, SubCategory, Notification, VisitedProfile, ShortlistedProfile
- Ops/quality: ActivityLog, ErrorLog, Feedback, Cms, Settings

The schema has grown incrementally via many migrations, reflecting active feature additions over time.

## 6) Shared Abstractions and Cross-Cutting Utilities

- `app/Custom/FrontendController.php`: shared web helpers
- `app/Custom/ApiController.php`: standardized API response helpers and safe execution wrappers
- `app/Helpers/AppHelper.php`: global utility functions (profile completeness, media helpers, formatting, OTP/SMS related helpers)
- `constants.php`: central static enums/messages/validation constants
- Middleware includes role checks and request activity logging (`ActivityLogMiddleware`)

## 7) Data and Persistence Notes

- DB appears MySQL-first in runtime/config and docker setup.
- SQL bootstrap assets exist in `sql/` and are used by seeding paths.
- Seeders initialize settings, roles, admin user, categories/subcategories, and reference datasets.

## 8) Operations and Delivery

### Local/Container

- `docker-compose.yml`: dev app + nginx
- `docker-compose.prod.yml`: production-oriented compose
- `Dockerfile`: multi-stage build with composer + php-fpm image

### CI/CD

GitHub workflows implement:

1. Build image
2. Push to GHCR
3. SSH deploy to VPS + compose update + artisan deploy/migrations

## 9) Quality and Testing Snapshot

- PHPUnit configured, but test suite currently contains only example tests.
- Sonar properties present with focused include paths.
- Activity logging and scheduled cleanup command are implemented.

## 10) Technical Debt / Risk Backlog (Top 10)

1. **Credential exposure risk**: hardcoded superadmin credentials in docs/seeding path.
2. **Global helper sprawl**: large function-based helper file reduces cohesion/testability.
3. **Controller-heavy business logic**: service boundaries are inconsistent across modules.
4. **Mixed frontend build tooling**: Vite is active while Mix remains as dependency baggage.
5. **Inconsistent naming/typos**: e.g., misspellings in route/method names reduce maintainability.
6. **Weak test coverage**: minimal automated verification for critical auth/job/registration flows.
7. **Potentially broad activity logging**: request payload logging may capture sensitive business/user data.
8. **Domain constants in flat file**: large static maps in `constants.php` are hard to evolve/version.
9. **Error handling inconsistencies**: some places still use abrupt debugging patterns and silent catches.
10. **Large migration history without consolidation strategy**: setup complexity and drift risk increase over time.

## 11) Suggested Next Refactor Sequence

1. Remove credential leakage from docs/seed defaults; enforce environment-based bootstrap.
2. Add integration tests for: register/login/OTP, job CRUD, apply flow, admin auth gate.
3. Extract high-churn helper logic into focused service classes with unit tests.
4. Standardize API/web error handling and response contracts.
5. Clean frontend toolchain by deprecating unused Mix artifacts.

## 12) Quick Orientation for New Work

If implementing new features:

- Route additions go in the correct surface file (`guest/web/admin/api`).
- Reuse API response patterns from `ApiController` for JSON consistency.
- Prefer adding service-layer methods over extending global helper functions.
- Add migration + seeder updates together when introducing reference data.
- Add at least one feature test per endpoint/workflow changed.
