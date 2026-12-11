# FarmLedger

A farm record-keeping web app for small farmers, with a built-in **MCP (Model Context Protocol) server**
so an AI assistant such as Claude can read and update the farm's records through authenticated tools.

**Stack:** PHP Laravel 12 · MySQL · HTML5 / CSS3 / Bootstrap 5 / JavaScript (Chart.js) · Laravel MCP

## Features

- Register / login; every farmer sees only their own data (policies + owner-scoped queries)
- Plots, crops (by season), expenses (by category), harvest sales
- Dashboard with profit cards and charts; per-plot, per-crop and per-season reports
- CSV export (with spreadsheet formula-injection protection)
- Personal API tokens (hashed, shown once, revocable, max 10)
- MCP server: 5 tools, 1 resource, 1 prompt over HTTP and stdio, see [docs/MCP_SETUP.md](docs/MCP_SETUP.md)
- Login and MCP rate limiting, security headers, validation shared between web forms and MCP tools

## Setup

Requirements: PHP 8.2+, Composer, MySQL (XAMPP is fine).

```powershell
composer install
copy .env.example .env
php artisan key:generate
# create an empty MySQL database named farmledger, check DB_* in .env
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000. Demo logins (password `password`): `rahim@farmledger.test` (full sample data) and
`karim@farmledger.test`.

## Tests

```powershell
php artisan test
```

Tests run on in-memory SQLite and cover auth, authorization, CRUD, profit maths, CSV export, MCP tools/auth,
rate limits and seeders.

## Project layout

| Path | Purpose |
|---|---|
| `app/Http/Controllers` | Web controllers (thin) |
| `app/Services/ProfitService.php` | Income, expense and profit calculations |
| `app/Support/*Rules.php` | Validation rules shared by web and MCP |
| `app/Mcp` | MCP server, tools, resource, prompt |
| `app/Policies` | Per-record authorization |
| `routes/web.php`, `routes/ai.php` | Web and MCP routes |
| `database/seeders/DemoFarmSeeder.php` | Demo data |
| `docs/` | Plan, ER diagram, MCP guide, security notes |

## Documentation

- [ER diagram](docs/ER_DIAGRAM.md)
- [MCP setup guide](docs/MCP_SETUP.md)
- [7-day / 40-commit plan](docs/PLAN.md)
