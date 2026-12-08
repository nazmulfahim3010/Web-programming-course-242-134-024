# Connecting an AI assistant to FarmLedger (MCP)

FarmLedger exposes your farm data through the Model Context Protocol. Every call runs as **you**
(the owner of the token), so an assistant can never see another farmer's records.

## 1. Get a token

1. Run the app (`php artisan serve`) and log in. Demo farmer: `rahim@farmledger.test` / `password`
   (after `php artisan migrate --seed`).
2. Open **AI assistant** in the navbar and create a token. It looks like `flk_...`.
3. Copy it now: it is shown only once and stored as a hash. You can revoke it from the same page.

## 2. What the assistant can do

| Kind | Name | Purpose |
|---|---|---|
| Tool | `list_plots` | Plots with area, soil and crop counts |
| Tool | `list_crops` | Crops, filter by plot, season or status |
| Tool | `add_expense` | Record a cost (validated like the web form) |
| Tool | `record_harvest` | Record a harvest sale |
| Tool | `profit_summary` | Income, expenses and profit, optionally per plot, crop or season |
| Resource | `farmledger://overview` | Markdown snapshot of the whole farm |
| Prompt | `seasonal_review` | Asks the assistant for a review of one season |

## 3. Option A: remote (HTTP) endpoint

Endpoint: `POST http://localhost:8000/mcp/farmledger` with header `Authorization: Bearer <token>`.

Quick check with curl:

```powershell
curl.exe -s -X POST http://localhost:8000/mcp/farmledger `
  -H "Authorization: Bearer flk_YOURTOKEN" -H "Content-Type: application/json" `
  -H "Accept: application/json, text/event-stream" `
  -d '{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"tools/list\"}'
```

Claude Code:

```powershell
claude mcp add --transport http farmledger http://localhost:8000/mcp/farmledger --header "Authorization: Bearer flk_YOURTOKEN"
```

## 4. Option B: local (stdio) server

The project's `.mcp.json` already defines it. Set the token and start your client in the project folder:

```powershell
$env:FARMLEDGER_TOKEN = "flk_YOURTOKEN"
claude
```

Claude Desktop (`claude_desktop_config.json`):

```json
{
  "mcpServers": {
    "farmledger": {
      "command": "C:\xampp\php\php.exe",
      "args": ["artisan", "farmledger:mcp"],
      "cwd": "E:\Web-programming-course-242-134-024\farmledger",
      "env": { "FARMLEDGER_TOKEN": "flk_YOURTOKEN" }
    }
  }
}
```

## 5. Test with MCP Inspector

```powershell
$env:FARMLEDGER_TOKEN = "flk_YOURTOKEN"
npx @modelcontextprotocol/inspector C:\xampp\php\php.exe artisan farmledger:mcp
```

Open the printed URL, click **Connect**, then **Tools > List tools** and run `profit_summary`.
For the HTTP endpoint choose transport "Streamable HTTP", enter the URL and add the Authorization header.

## 6. Things to try

- "Which plot made the most profit this season?"
- "Record 40 kg of tomato sold today at 55 taka per kg" (the assistant finds the crop id with `list_crops`)
- "Add a 1200 taka fertilizer expense to North field"
- Use the `seasonal_review` prompt with `Boro 2026`.

## Troubleshooting

- **401 Unauthorized**: token missing, mistyped or revoked.
- **"set FARMLEDGER_TOKEN"** from the stdio server: the variable is not set in the client's environment.
- **429**: more than 120 requests per minute.
