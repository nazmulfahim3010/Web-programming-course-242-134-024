# FarmLedger - 7 day plan (40 commits)

Start 30 Nov 2026, finish 6 Dec 2026. One commit = one small feature.

| Day | Date | Theme | Commits |
|---|---|---|---|
| 1 | 30 Nov | Foundation, auth, plots | 1 Scaffold + plan + README. 2 Bootstrap layout. 3 Register / login / logout. 4 Plots migration, model, factory. 5 Plot CRUD (owner only). 6 Dashboard shell with counters. |
| 2 | 1 Dec | Crops and expenses | 7 Crops table + model. 8 Crop CRUD. 9 Expenses table + model. 10 Expense CRUD. 11 Expense filters (date, category, plot). 12 Plot detail page. |
| 3 | 2 Dec | Harvests and profit | 13 Harvests table + model. 14 Record harvest / sale. 15 Profit service (per crop, per plot). 16 Dashboard charts (Chart.js). 17 Season report page. 18 CSV export. |
| 4 | 3 Dec | MCP server I | 19 Install laravel/mcp, register server route. 20 API tokens table + model. 21 Token management page. 22 Token auth middleware for /mcp. 23 Tool: list_plots / list_crops. 24 Tool: add_expense. |
| 5 | 4 Dec | MCP server II | 25 Tool: record_harvest. 26 Tool: profit_summary. 27 Resource: farm overview. 28 Prompt: seasonal review. 29 Local stdio server + .mcp.json. 30 MCP feature tests. |
| 6 | 5 Dec | Quality | 31 Auth and plot tests. 32 Crop and expense tests. 33 Harvest and profit tests. 34 Validation and authorization hardening. 35 Responsive UI polish. |
| 7 | 6 Dec | Delivery | 36 Demo seeders. 37 MCP Inspector / Claude setup guide. 38 ER diagram + README. 39 Security review fixes. 40 Final cleanup and tag. |

## MCP surface (target)

| Kind | Name | Purpose |
|---|---|---|
| Tool | `list_plots`, `list_crops` | Read the farmer's plots and crops |
| Tool | `add_expense` | Record an expense against a plot/crop |
| Tool | `record_harvest` | Record quantity, price and buyer for a crop |
| Tool | `profit_summary` | Income, expenses and profit for a season/plot/crop |
| Resource | `farmledger://overview` | Current farm snapshot |
| Prompt | `seasonal_review` | Guides the assistant through an end-of-season review |

Every MCP call is authenticated with a personal API token and scoped to that user's own data.
