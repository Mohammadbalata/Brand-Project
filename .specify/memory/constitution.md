<!--
  SYNC IMPACT REPORT
  ==================
  Version change: 0.0.0 (template) → 1.0.0
  Modified principles: N/A (initial population)
  Added sections:
    - Principle I: Performance First
    - Principle II: Security by Default
    - Principle III: Clean Architecture
    - Principle IV: Testing Discipline
    - Principle V: Simplicity & Maintainability
    - Section: Technology Constraints
    - Section: Development Workflow
    - Governance rules
  Removed sections: None
  Templates requiring updates:
    - .specify/templates/plan-template.md ✅ no changes needed
    - .specify/templates/spec-template.md ✅ no changes needed
    - .specify/templates/tasks-template.md ✅ no changes needed
  Follow-up TODOs: None
-->

# Gaza Damage Assessment Platform Constitution

## Core Principles

### I. Performance First

- Every database query MUST be optimized: use eager loading
  (`with()`) to prevent N+1 queries, add indexes for filtered
  and sorted columns, and paginate large result sets.
- Redis MUST be used for caching frequently accessed data
  (permissions, location hierarchies, dashboard aggregates).
- Queue heavy operations (PDF generation, email dispatch,
  file uploads to S3) via Laravel's job system — never block
  the HTTP request cycle.
- Filament table queries MUST scope data via
  `getEloquentQuery()` to avoid loading records the user
  cannot access.
- API responses MUST use API Resources to control payload
  size and avoid over-fetching.

### II. Security by Default (NON-NEGOTIABLE)

- All user input MUST be validated through Form Request
  classes — no inline validation, no unvalidated input.
- Spatie Shield MUST enforce role-based access on every
  Filament Resource and API endpoint. Policies are
  auto-generated; hand-editing requires documented
  justification.
- Sanctum MUST guard all citizen-facing API routes. The
  `web` guard is reserved for admin/Filament users only.
- Location-based scoping MUST restrict data visibility:
  `scopeVisibleTo()` on models, `getEloquentQuery()` on
  Filament Resources. Super admins bypass; all others are
  filtered.
- Sensitive files (`.env`, credentials, storage logs) MUST
  never be committed. Only `.env.example` is tracked.
- Mass-assignment protection MUST be enforced via `$fillable`
  on every model — never use `$guarded = []`.
- SQL injection prevention: always use Eloquent or
  parameterized queries — never raw concatenated SQL.

### III. Clean Architecture

- **Service pattern**: domain logic lives in `app/Services/`.
  Controllers stay thin (delegate to services). No Repository
  layer.
- **Actions** for single-purpose operations with one public
  `execute()` or `handle()` method.
- **Enums** in `app/Enums/` for all finite-state values
  (statuses, roles, types). No magic strings.
- **Helpers** (`ApiHelpers`, `PanaleHelpers`) for cross-cutting
  utility — auto-loaded, stateless, pure functions only.
- Models MUST declare relationships, scopes, casts, and
  accessors. Business logic belongs in Services, not Models.
- File organization follows Laravel + Filament conventions:
  Resources in `app/Filament/Resources/` with subdirectory
  grouping, Forms/Tables/Pages as separate classes.
- PSR-12 compliance enforced via Pint. Type-hint every
  parameter and return value.

### IV. Testing Discipline

- PHPUnit 11 is the testing framework. Feature tests MUST
  cover all API endpoints and critical Filament actions.
- Every new Service method MUST have at least one unit test
  verifying its core behavior.
- Tests MUST NOT depend on external services (S3, Redis in
  production mode). Use fakes and mocks.
- Database tests MUST use `RefreshDatabase` or transactions
  to ensure isolation.

### V. Simplicity & Maintainability

- YAGNI: do not add features, abstractions, or configuration
  points that are not immediately needed.
- Prefer three similar lines of code over a premature
  abstraction. Extract only when a pattern repeats three or
  more times with variation.
- Migrations MUST never edit a merged migration — always
  create a new one.
- Spatie Activitylog (`LogsActivity` trait) MUST be applied
  to all domain models tracking create/update/delete.
- Code, variable names, class names, and file names MUST be
  English. UI strings MUST be bilingual (Arabic + English)
  via `lang/` files.
- Comments MUST be English and only added where logic is
  non-obvious. Do not add docblocks to self-explanatory
  methods.

## Technology Constraints

The technology stack is **locked** — do not suggest
alternatives unless explicitly asked:

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.2+, Laravel 12 |
| Admin Panel | Filament v4, Livewire |
| Permissions | Spatie Shield 4 |
| Audit Trail | Spatie Activitylog |
| Frontend (admin) | Tailwind v4, Alpine (via Filament) |
| Build | Vite 7 |
| Database | MySQL 8 |
| Cache / Queue | Redis |
| File Storage | AWS S3 (Flysystem) |
| PDF | DomPDF |
| Testing | PHPUnit 11 |
| Formatting | Pint (PSR-12) |

**Forbidden actions**:
- Do not add new packages without explicit approval.
- Do not run `composer update` or `npm update` — only
  `install`.
- Do not run `migrate:fresh` or `db:seed` without approval.
- Do not suggest switching from Filament to custom admin.
- Do not add a Repository layer.

## Development Workflow

- **Branching**: never commit to `main` directly. Work on
  feature branches using kebab-case naming
  (`feature/damage-report-export`).
- **Commit style**: English, conventional commits (`feat:`,
  `fix:`, `refactor:`, `chore:`).
- **After pulling**:
  ```
  composer install && npm install \
    && php artisan migrate \
    && php artisan optimize:clear
  ```
- **After permission changes**:
  ```
  php artisan shield:generate --all
  php artisan permission:cache-reset
  ```
- **Before modifying code**: read the existing file first,
  match its style. If refactoring, present a diff plan before
  writing.
- **Code review**: all PRs MUST verify compliance with this
  constitution's principles before merge.

## Governance

This constitution is the authoritative source of project
standards. It supersedes ad-hoc decisions and informal
conventions.

- **Amendments** require: (1) a documented rationale,
  (2) review of impact on existing code, and
  (3) an updated version number following SemVer.
- **Version policy**: MAJOR for principle removals or
  backward-incompatible redefinitions; MINOR for new
  principles or materially expanded guidance; PATCH for
  clarifications and wording fixes.
- **Compliance review**: every PR MUST be checked against
  this constitution. Violations MUST be resolved or
  justified in the Complexity Tracking section of the
  implementation plan.
- **Runtime guidance**: refer to `CLAUDE.md` for
  agent-specific development guidance that supplements
  this constitution.

**Version**: 1.0.0 | **Ratified**: 2026-04-23 | **Last Amended**: 2026-04-23
