# FarmLedger – Technical Document

## 1. Architecture
MVC web application in Laravel 12. Browser pages are served by controllers and Blade views; the same business rules are reused by the MCP server.

```
Browser ──> routes/web.php ──> Controllers ──> Models ──> MySQL
Claude ───> routes/ai.php ──> FarmLedgerServer ──> Tools ──┘
                 (Bearer token)        │
                                       └─> shared: Support/*Rules, ProfitService
```

## 2. Database (ER summary)
Tables: `users`, `plots`, `crops`, `expenses`, `harvests`, `api_tokens`. Every record has `user_id`.
- user 1─* plots, crops, expenses, harvests, api_tokens
- plot 1─* crops, expenses, harvests; crop 1─* harvests; crop 0..1─* expenses
- `plots(user_id, name)` unique; deleting a plot cascades; deleting a crop keeps expenses (`crop_id` set null).
- Full diagram: `docs/ER_DIAGRAM.md` (Mermaid).

## 3. Main components
| Component | Role |
|---|---|
| Controllers | Auth, Dashboard, Plot, Crop, Expense, Harvest, Report, Export, ApiToken |
| Form Requests | Validation for crops, plots, expenses, harvests |
| `ExpenseRules`, `HarvestRules` | One rule set used by web forms and MCP tools |
| `ProfitService` | income = quantity × price; profit = income − expenses; totals per plot, crop, month, category (computed in PHP, DB-independent) |
| Policies | Plot, Crop, Expense, Harvest: only the owner may view, change or delete |
| Middleware | `AuthenticateApiToken` (Bearer), `SecurityHeaders`, throttle |
| MCP | `FarmLedgerServer` with 5 tools, `FarmOverviewResource`, `SeasonalReviewPrompt` |
| `farmledger:mcp` | Artisan command for the stdio transport, authenticates with `FARMLEDGER_TOKEN` |

## 4. MCP design
- **Web endpoint:** `POST /mcp/farmledger`, `Authorization: Bearer flk_...`, throttle 120/min.
- **Stdio:** `php artisan farmledger:mcp` with `FARMLEDGER_TOKEN` environment variable.
- **Tools:** `list_plots`, `list_crops`, `add_expense`, `record_harvest`, `profit_summary`.
- **Resource:** `farmledger://overview` (markdown snapshot). **Prompt:** `seasonal_review`.
- Every call runs as the token owner, so data from other farmers is never reachable.
- Tokens: random, stored as SHA-256 hash, shown once, revocable, max 10 per farmer.

## 5. Security measures
Policies and owner-scoped queries · bcrypt passwords · session regeneration · CSRF · Blade escaping (no unescaped output) · Eloquent bound queries · login/register rate limit 10/min · CSV formula-injection guard · explicit `$fillable` · security headers · `APP_DEBUG=false` by default. Details: `docs/SECURITY.md`.

## 6. Testing
PHPUnit 11 with in-memory SQLite: 56 tests, about 300 assertions. Covers authentication, authorization, CRUD, profit maths, CSV, XSS/SQL-injection input, MCP auth and tools, rate limits, token lifecycle, moving a crop between plots, and the demo seeder. Run: `php artisan test`.

## 7. Installation
```
composer install
copy .env.example .env
php artisan key:generate
# create MySQL database "farmledger", set DB_* in .env
php artisan migrate --seed
php artisan serve
```

## 8. Development process
40 commits over 7 days following `docs/PLAN.md`: foundation, plots/crops, expenses/harvests, profit and charts, MCP server, tests and hardening, seeders, documentation and release tag `v1.0.0`.

## 9. Known limitations
No email verification or password reset; tokens have no scopes; tested on SQLite, MySQL run is recommended before deployment.
