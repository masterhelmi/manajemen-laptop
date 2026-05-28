# AGENTS.md — Manajemen Stok & Katalog Laptop

## Project

Laravel 13 + PHP 8.3 app for laptop stock management and e-catalog ("Karya Notebook Komputer"). Currently a fresh scaffold — no custom code written yet.

- **DB**: MySQL in production (`.env`), SQLite `:memory:` in tests (`phpunit.xml`)
- **Frontend**: Vite + Tailwind CSS 4 + Bootstrap 5.3 (design docs in `.agents/design.md`)
- **Testing**: Pest PHP 4 (`pestphp/pest-plugin-laravel`)

## Commands

| Purpose | Command |
|---|---|
| Full setup | `composer run setup` |
| Dev servers | `composer run dev` (artisan serve + queue:listen + vite) |
| Run tests | `composer run test` |
| Vite build | `npm run build` |
| Vite dev | `npm run dev` |

All dev commands use `composer run` (not npm scripts for PHP side).

## Testing

- Feature tests in `tests/Feature/`, unit tests in `tests/Unit/`
- Run single test file: `php artisan test tests/Feature/SomeTest.php`
- Tests use in-memory SQLite — no external DB needed

## Structure

- `app/Models/` — Eloquent models (only `User` exists)
- `app/Http/Controllers/` — route handlers (empty scaffold)
- `routes/web.php` — web routes
- `database/migrations/` — schema (3 default Laravel migrations)
- `resources/views/` — Blade templates
- `.agents/design.md` — canonical UI/UX guidelines (colors, components, layout)

## Style

- PSR-4 autoloading (`App\` → `app/`, `Tests\` → `tests/`)
- Laravel Pint for PHP CS fixer
- EditorConfig: spaces, 4-space indent, LF line endings
- Blade component naming: `layouts.app`, `partials.*`

## Notes

- No authentication scaffold yet (`laravel/ui` or `jetstream`/`breeze` not installed)
- `.env` is gitignored — copy from `.env.example`
- `APP_KEY` must be set before running (done by `composer run setup`)
- Queue driver defaults to `database` (table created by default migration)
