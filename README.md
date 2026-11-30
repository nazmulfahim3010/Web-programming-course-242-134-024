# FarmLedger

A farm record-keeping web app for small farmers, with a built-in **MCP (Model Context Protocol) server**
so an AI assistant such as Claude can read and update the farm's records through safe, authenticated tools.

**Stack:** PHP Laravel 12 · MySQL · HTML5 / CSS3 / Bootstrap 5 / JavaScript · Laravel MCP

## Idea

Small farmers track plots, crops, expenses and harvest sales in notebooks. FarmLedger replaces the notebook with:

- a web dashboard (plots, crops, expenses, harvests, profit per plot/crop, CSV export), and
- an MCP server that exposes the same data as **tools**, **resources** and **prompts**, so a farmer can ask an
  assistant "How much did I spend on fertiliser this season?" or say "Record 40 kg of tomato harvested today
  at 55 taka/kg" and the assistant calls the app's tools directly.

See [docs/PLAN.md](docs/PLAN.md) for the 7-day / 40-commit plan.

Status: work in progress.
