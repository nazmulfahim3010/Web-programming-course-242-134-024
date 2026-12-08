# Security review

| Area | Status |
|---|---|
| Authorization | Every record is owner-scoped; policies for plots, crops, expenses, harvests; other farmers get 403/404 (tested) |
| Passwords | Bcrypt via the `hashed` cast; minimum 8 characters; session regenerated on login/register |
| Brute force | `throttle:10,1` on login and register; `throttle:120,1` on MCP |
| SQL injection | Eloquent / bound parameters only; search input is tested with injection strings |
| XSS | Blade `{{ }}` escaping everywhere, no `{!! !!}` in views (tested) |
| CSRF | Laravel CSRF on all web forms; the MCP endpoint is stateless and uses Bearer tokens |
| API tokens | Random, stored as SHA-256 hash, shown once, revocable, max 10 per farmer |
| MCP | Calls run as the token owner; inputs validated by the same rules as the web forms |
| CSV export | Cells starting with `= + - @` are neutralised against formula injection |
| Mass assignment | Explicit `$fillable` lists; ownership ids set server-side |
| Headers | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` |
| Config | `.env.example` now defaults to `APP_DEBUG=false` and encrypted sessions; keep `.env` out of git |

Known limits: no email verification or password reset, no per-token scopes (a token can do everything its owner can).
