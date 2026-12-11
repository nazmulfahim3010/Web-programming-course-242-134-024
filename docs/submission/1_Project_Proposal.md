# FarmLedger – Project Proposal

**Course:** Web Programming  **Student:** Nazmul Fahim  **Version:** 1.0.0
**GitHub:** https://github.com/nazmulfahim3010/Web-programming-course-242-134-024 (branch `farmledger`, tag `v1.0.0`)

## 1. Overview
FarmLedger is a farm record-keeping web application for small farmers. It replaces the paper notebook with a digital ledger of plots, crops, expenses and harvest sales, and calculates profit automatically. It also contains an **MCP (Model Context Protocol) server**, so an AI assistant such as Claude can read and update a farmer's records by conversation.

## 2. Problem and motivation
- Many small farmers keep accounts in a notebook, or not at all.
- Without records they cannot tell which crop earned a profit and which made a loss, so next season's decisions are guesses.
- Filling in forms is slow for busy farmers; speaking to an assistant is easier.

## 3. Objectives
1. Give each farmer a private, simple place for plots, crops, costs and sales.
2. Show profit and loss per plot, per crop and per season with charts.
3. Let an AI assistant work with the same data safely, using personal API tokens.
4. Build it with a clean, tested, secure Laravel codebase.

## 4. Technology stack
PHP 8.2 / Laravel 12 · MySQL · HTML5, CSS3, Bootstrap 5, JavaScript, Chart.js · Laravel MCP 1.3 · PHPUnit 11.

## 5. Features list
**Accounts:** register, login, logout, session protection, login rate limit.
**Plots:** create, edit, delete, list; area with units (decimal, bigha, acre, hectare), soil type, location, notes.
**Crops:** per plot and season, variety, planting and expected harvest dates, status (growing / harvested / failed).
**Expenses:** categories (seed, fertilizer, pesticide, labor, irrigation, machinery, transport, other), linked to a plot and optionally a crop; filter by category and date.
**Harvest sales:** quantity, unit, price per unit, buyer, date; income is calculated automatically.
**Profit and reports:** dashboard cards, charts (monthly, per crop, expense breakdown), season report.
**CSV export:** expenses, harvests and season report, protected against spreadsheet formula injection.
**AI assistant (MCP):** personal API tokens (hashed, shown once, revocable, max 10); 5 tools (list plots, list crops, add expense, record harvest, profit summary), 1 resource (farm overview), 1 prompt (seasonal review); HTTP and stdio transports.
**Security:** owner-only access via policies, validation shared by web and MCP, security headers, rate limits.
**Quality:** 56 automated tests, demo seeders, documentation.

## 6. Expected outcome
A working, documented web app that a farmer can use from a phone or computer, with an AI assistant option, delivered in 40 commits over 7 days.

## 7. Limitations and future work
No email verification or password reset yet; no per-token permissions. Future: Bangla interface, voice input, market-price and weather data, mobile app.

## 8. Market research summary
Existing tools either advise farmers (Bangladeshi apps such as Khamari, Rice Solution, Weather4Farmers) or offer full record-keeping at USD prices and in English only (Farmbrite, Agrivi). No competitor found links a simple farm ledger to an AI assistant through MCP. FarmLedger targets this niche: a free, simple, profit-focused ledger for smallholders. Full analysis, comparison table and SWOT: *6_Market_Research.pdf*.
