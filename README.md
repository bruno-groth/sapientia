# Sapientia — Sistema de Gestão do Conhecimento

Multi-tenant SaaS platform for structured, culturally-rich personal knowledge management (PKM). Think Duolingo for any field of knowledge — guided study, visual calendar, progress tracking.

## Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 (PHP 8.4) + Sail (Docker) |
| Frontend | Vue 3 (Composition API) + Inertia.js + Tailwind CSS |
| Database | MySQL 8.0 (single-database, `tenant_id`) |
| Auth | Laravel Breeze (email/password) |
| Roles & Permissions | Spatie Laravel Permission |
| Multitenancy | Spatie Laravel Multitenancy |
| Queues | Redis + Laravel Horizon |
| Testing | PHPUnit |

## Features

- **Knowledge Map** — hierarchical structure: Domain → Subdomain → Topic → Concept. Visual grid of domain cards with radial color wash and progress bars.
- **Study Mode** — focused, sidebar-free study page with live timer, book reference selection, markdown note area, and one-click session recording.
- **Study Calendar** — 3 months side-by-side. Each day with a session shows the author portrait or book cover at 100% opacity, with gold bottom border and checkmark badge.
- **Dashboard (Daily Briefing)** — StudyQueue at the top showing what to study next (active learning path or `in_progress` concepts first), progress circles, streak bar.
- **Learning Paths** — ordered sequences of concepts. The active path feeds the Dashboard StudyQueue.
- **Notes (Knowledge Diary)** — notes created during Study Mode automatically appear here, grouped by date, filterable by domain.
- **Library** — visual grid of books and works used as references. Book covers served locally from `public/images/books/`.
- **Progress** — overall progress circle + per-domain breakdown + weekly activity bar.
- **Streaks** — consecutive study day tracking with best streak history.
- **Multitenancy** — complete data isolation per tenant (via `tenant_id` + `BelongsToTenant` trait).

## Visual Identity

- **Primary color:** dourado `#C8941A` — buttons, active nav, cultural borders, badges
- **Background:** creme `#FAF8F3` — replaces generic off-white gray
- **Sidebar:** white with subtle right border, gold "S" emblem logo, "SAPIENTIA · Estudos Clássicos"
- **Typography:** Inter (body) + Playfair Display (headings, logo — classical serif)
- **Cultural elements:** author portraits and book covers as full-bleed calendar cell backgrounds, amber/gold tones

## Quick Start

```bash
cp .env.example .env

./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install && ./vendor/bin/sail npm run dev
```

Default credentials (from `DatabaseSeeder`):
- **Super Admin**: `admin@demo.com` / `password`
- **Regular User**: `user@demo.com` / `password`
- **Tenant**: `demo.localhost` (add to `/etc/hosts`: `127.0.0.1 demo.localhost`)

## Seeding Demo Data

```bash
# Seed knowledge structure + books + study sessions
./vendor/bin/sail artisan db:seed --class=StudySeeder
```

The seeder creates 6 classical books with local portraits (`platao.jpg`, `aristoteles.jpg`, `nietzsche.jpg`, `marco_aurelio.jpg`, `adam_smith.jpg`, `karl_marx.jpg`) and 90 days of study session history.

## Adding a New Tenant-Scoped Model

1. Create migration with `tenant_id` column:
```php
$table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
```

2. Add `BelongsToTenant` trait to the model:
```php
use App\Models\Concerns\BelongsToTenant;

class MyModel extends Model
{
    use HasFactory, BelongsToTenant;
}
```

See `docs/MULTITENANCY_QUICK_START.md` for full details.

## Running Tests

```bash
./vendor/bin/sail artisan test
```

## Horizon (Queue Dashboard)

```bash
./vendor/bin/sail artisan horizon
```

Access at `http://localhost/horizon` (super-admin only).

## Docs

| Document | Content |
|----------|---------|
| `SAPIENTIA.md` | Full product spec: data model, flows, business rules |
| `FRONTEND_UX.md` | UX specification: flows, mockups, component list |
| `TASKS.md` | Implementation roadmap and decision log |
| `AUTHORIZATION_SETUP.md` | Roles, permissions, and middleware |
| `REDIS_HORIZON_SETUP.md` | Queue and Horizon configuration |
| `docs/MULTITENANCY_QUICK_START.md` | How to add tenant-scoped models |
| `docs/MULTITENANCY_SINGLE_DATABASE_SETUP.md` | Full multitenancy setup details |
| `.github/instructions/agent.instructions.md` | AI agent implementation guidelines |
