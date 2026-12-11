# FarmLedger – Market Research and Competitor Analysis

*Method: desktop research of vendor pages, software directories (Capterra, G2, GetApp) and news about Bangladeshi farmer apps, December 2026. Prices come from third-party listings that disagree with each other, so treat them as indicative and confirm on each vendor's site. Scores in section 4 are the author's own judgement, not measured data.*

## 1. Market landscape
Software for farmers falls into three groups:
1. **International farm management suites** (Farmbrite, AgSquared, Agrivi, Cropin): full-featured, English, priced in USD or by quote, built for farms in North America, Europe and large agribusiness.
2. **Simple record-keeping apps** (for example Ranchr for cattle, EasyFarm, FarmKeep): cheaper, but usually limited to one use (livestock) or to desktop software.
3. **Bangladeshi government and startup apps** (BARC Khamari, Digital Khamari, Rice Solution, Weather4Farmers, FarmRise, Sofol by iFarmer): focus on advice, weather, disease diagnosis, input verification, credit and market access, **not on the farmer's own income and expense ledger**.

## 2. Competitors reviewed
| Product | Origin | What it does | Pricing (indicative) | Gap relative to FarmLedger |
|---|---|---|---|---|
| **Farmbrite** | International | Crop and livestock records, inventory, built-in accounting with P&L, mobile app, API | Listings show roughly $29–39 per month, with cheaper accounting-only and livestock plans; sources disagree | Paid in USD, English only, no AI assistant connection, features are more than a small farmer needs |
| **AgSquared** | International | Crop planning and records | Quote or paid plans (listing: contact vendor for top tier) | Paid, US-style units and workflows |
| **Agrivi** | Europe | Crop-focused management for small to medium farms, many modules | Custom quote | Quote-based, complex, no published low-cost plan |
| **Cropin** | India | Enterprise crop intelligence and predictions | Contact for pricing | Aimed at agribusiness, not individual smallholders |
| **Ranchr** | International | Cattle record app | About $130 per year, free tier | Livestock only |
| **Sofol / iFarmer** | Bangladesh | Agent-assisted farming, finance, farmer profile, weather | Not a ledger product; tied to the company's program | Farmer depends on the company; no self-service ledger or profit report |
| **Khamari (BARC)** | Bangladesh | Upazila crop suitability and production technology information | Free | Information only, no records |
| **Digital Khamari** | Bangladesh | Livestock app with veterinary directory | Free | Livestock advice, not accounts |
| **Rice Solution, Weather4Farmers, FarmRise** | Bangladesh | Rice problem diagnosis, agro-weather, product authenticity and rewards | Free | Single-purpose tools; none calculates profit |

## 3. Findings
1. **Records and advice are separate markets.** Bangladeshi apps mostly give advice (what to grow, weather, disease). International tools give records, but at prices and complexity aimed at commercial farms.
2. **Profit per crop is rarely offered to small farmers in a simple form.** Farmbrite and Agrivi can do it, but inside large feature sets.
3. **No competitor found connects the farm ledger to an AI assistant through an open protocol.** (This is a limited search; a competitor may exist that was not found.)
4. **Cost and language are barriers.** USD subscriptions and English-only interfaces exclude many smallholders.

## 4. Comparison (author's assessment, 1 = weak, 5 = strong)
| Criterion | FarmLedger | Farmbrite | Agrivi | BD advisory apps |
|---|---|---|---|---|
| Income and expense ledger | 4 | 5 | 4 | 1 |
| Profit per plot / crop / season | 4 | 4 | 4 | 1 |
| Simplicity for a small farmer | 4 | 3 | 2 | 4 |
| Cost for a smallholder | 5 (free, self-hosted) | 2 | 1 | 5 |
| AI assistant integration (MCP) | 5 | 1 | 1 | 1 |
| Breadth (livestock, inventory, weather, tasks) | 1 | 5 | 5 | 3 |
| Bangla language | 1 (not yet) | 1 | 1 | 4 |
| Maturity, support, mobile app | 1 | 5 | 5 | 3 |
| **Total (of 40)** | **25** | **26** | **23** | **22** |

## 5. SWOT of FarmLedger
- **Strengths:** focused on the one thing smallholders lack (profit per crop); free and open; AI-ready through MCP; secure and tested; simple to learn.
- **Weaknesses:** no Bangla interface, no mobile app, no livestock, inventory or weather, not deployed, one developer, tested mainly on SQLite.
- **Opportunities:** large number of smallholders with paper records; growing use of AI assistants; Bangla and voice input would make the AI feature much more useful; partnerships with NGOs or extension services.
- **Threats:** established suites adding AI features; government or startup apps adding a ledger; low smartphone and data access in some areas; farmers' reluctance to trust new tools.

## 6. Analytical result
- FarmLedger does **not** beat established suites on breadth or maturity (Farmbrite scores 26 against its 25 in this assessment). It should not be pitched as a replacement for them.
- It **wins in a narrow niche**: a free, simple, profit-focused ledger for individual smallholders, with an AI assistant that can add and query records. On cost and AI integration it is clearly ahead; on simplicity it is level with the local advisory apps.
- The Bangladeshi apps are **complements, not competitors**: they tell a farmer what to grow, FarmLedger tells them whether it paid off.
- **Priority improvements** to strengthen the position: (1) Bangla interface, (2) mobile-friendly installable web app, (3) voice input through the assistant, (4) hosted live version, (5) email verification and password reset.

**Suggested pitch line:** "Existing tools either advise farmers or charge them in dollars for features they don't need. FarmLedger is the free, simple ledger that tells a smallholder what each crop really earned, and lets an AI assistant keep the book."

## 7. Limits of this research
Based on public listings and a limited number of searches; prices and features change; Krishi-related Bangladeshi apps other than those above were not found in the search, so the local landscape may be larger than shown; the scores are subjective.

## Sources
- Farmbrite listings: [Capterra](https://www.capterra.com/p/136765/Farmbrite/), [GetApp](https://www.getapp.com/operations-management-software/a/farmbrite/), [vendor pricing](https://farmbrite.com/pricing), [SafetyCulture review](https://safetyculture.com/apps/farm-management-software)
- Agrivi and Cropin: [G2 Agrivi pricing](https://www.g2.com/products/agrivi/pricing), [Capterra Agrivi](https://www.capterra.com/p/136084/Agrivi/)
- Other record-keeping apps: [Alabama Extension guide](https://www.aces.edu/blog/topics/farm-management/choosing-the-right-farm-business-management-software/), [Capterra AgSquared](https://www.capterra.com/p/131800/AgSquared/pricing/), [Capterra Ranchr](https://www.capterra.com/p/233052/Ranchr/)
- Bangladesh apps: [Khamari](https://apps.apple.com/am/app/khamari/id6503295409), [UNB: Bangladeshi mobile apps for farmers](https://unb.com.bd/news/tag/81159), [Rice Solution](https://apps.apple.com/tn/app/rice-solution/id1663661762), [Daily Star](https://www.thedailystar.net/node/3263131)
