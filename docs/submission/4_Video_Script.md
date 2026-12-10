# Screen recording script (about 6–7 minutes)

Record with OBS or Windows Game Bar (Win+G). Before recording: run `php artisan migrate --seed`, `php artisan serve`, create a token for rahim, and have Claude (or MCP Inspector) connected. Upload to Google Drive, set sharing to "Anyone with the link can view", and paste the link in the form.

| Time | Show | Say |
|---|---|---|
| 0:00 | Home page | "I am Nazmul Fahim. This is FarmLedger, a farm record-keeping app with an AI-ready MCP server." |
| 0:30 | Slide or home page | Problem: farmers keep paper notebooks and cannot tell which crop made a profit. Solution: a digital ledger that calculates profit and lets an AI assistant help. |
| 1:15 | Login as rahim → Dashboard | Cards for income, expenses, profit; charts by month, crop and expense category. |
| 2:00 | Plots, Crops | Plots with units, crops per season and status. |
| 2:45 | Add an expense live | Add a fertilizer expense; go back to the dashboard and show profit change. |
| 3:30 | Season report, CSV export | Compare crops; export CSV and open in Excel. |
| 4:00 | AI assistant page → Claude | Create token. In Claude: "Show profit summary", then "Record 40 kg tomato sold today at 55 per kg". Refresh the Harvests page to show it. |
| 5:00 | Login as karim | Show he cannot see rahim's data (privacy). |
| 5:20 | VS Code | Folder structure: controllers, `ProfitService`, `app/Mcp`, policies, tests. Run `php artisan test` (56 passing). |
| 6:10 | GitHub repo | 40 commits, README, docs, tag v1.0.0. |
| 6:40 | End | Limitations (no email verification) and future work (Bangla UI, voice, weather and prices). Thank you. |
