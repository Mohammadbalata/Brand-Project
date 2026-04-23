# Project Context

Gaza Damage Assessment — Laravel 12 + Filament 4 admin panel with Spatie Shield (roles/permissions) and Activitylog (audit trail). Bilingual Arabic/English platform. MySQL 8, Redis for cache/queue, AWS S3 for file storage, DomPDF for reports.

## Stack (locked — do not suggest alternatives unless asked)
- PHP 8.2+, Laravel 12, Filament v4, Livewire (via Filament)
- Spatie Shield 4 (permissions), Spatie Activitylog (audit)
- Tailwind v4, Vite 7, Alpine (via Filament)
- MySQL 8, Redis, S3 (Flysystem)
- PHPUnit 11, Pint (formatting)

## Architecture
- **Service pattern** for domain logic — no Repository layer
- Controllers stay thin — delegate to Services
- Services hold business logic and may call Eloquent directly
- Form Requests for all validation (no inline validation)
- Actions classes for single-purpose operations (one public method)
- Helpers: `app/Helpers/ApiHelpers.php`, `app/Helpers/PanaleHelpers.php` (auto-loaded)

## Conventions
- Code, variable names, class names, file names: **English only**
- Comments: English (unless explaining Arabic-specific logic)
- Commit messages: English, conventional style (`feat:`, `fix:`, `refactor:`, `chore:`)
- Branch names: English, lowercase, kebab-case (`feature/damage-report-export`)
- UI strings, Filament labels, notifications, emails: **Arabic + English via lang files**
- PSR-12 + Pint defaults
- Type-hint every parameter and return value
- Use `declare(strict_types=1);` only if the file already has it
- Migrations: never edit a merged migration — create a new one
- Activitylog: apply `LogsActivity` trait on all domain models with create/update/delete tracking

## Filament-specific
- Shield generates policies — run `php artisan shield:generate --all` after adding a Resource
- Do not hand-edit generated policies unless justified
- Use Filament's Forms/Tables/Infolists APIs — don't build custom Blade for admin screens
- After permission changes: `php artisan permission:cache-reset`

## What NOT to do
- Do not read `vendor/`, `node_modules/`, `storage/logs/`, `storage/framework/`, `public/build/`
- Do not run `composer update` or `npm update` — only `install`
- Do not run `migrate:fresh` or `db:seed` without explicit approval
- Do not add Repository layer — we decided against it
- Do not suggest switching from Filament to custom admin
- Do not add new packages without asking — check existing ones first
- Do not edit `.env` — only `.env.example` and tell me what to add locally

## When modifying code
- Read the existing file/class first — match its style
- If refactoring, show the diff plan before writing
- Don't output code Pint would reformat — match existing formatting
- State assumptions explicitly; ask before picking between interpretations

## Workflow
- Never commit to `main` directly — work on `mosbah-branch`
- After pulling: `composer install && npm install && php artisan migrate && php artisan optimize:clear`
- If migrations or permissions changed, also run `php artisan shield:generate --all`

<!-- SPECKIT START -->
For additional context about technologies to be used, project structure,
shell commands, and other important information, read the current plan
<!-- SPECKIT END -->
