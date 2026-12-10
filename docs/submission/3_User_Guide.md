# FarmLedger – User Guide

## 1. Start
Open the site, click **Start free**, and register with name, email and a password of at least 8 characters. (Demo accounts: `rahim@farmledger.test` / `password`.)

## 2. Add a plot
**Plots → New plot.** Enter the name, area and unit, location and soil type. A plot is a field you farm.

## 3. Add a crop
**Crops → New crop.** Choose the plot, crop name, season (for example "Boro 2026"), planting date and status. You need at least one plot first.

## 4. Record expenses
**Expenses → New expense.** Choose the plot, optionally the crop, category, amount (BDT), date and a short note. Use the filters on the list to see one category or period.

## 5. Record sales
**Harvests → Record harvest.** Choose the crop, quantity, unit, price per unit, buyer and date. Income is quantity × price.

## 6. Read your profit
- **Dashboard:** total income, expenses and profit, plus charts by month, crop and expense category.
- **Crop and plot pages:** profit for just that crop or plot.
- **Season report:** pick a season to compare crops.
A red profit figure means a loss.

## 7. Export
On the expense, harvest and report pages use **Export CSV** and open the file in Excel.

## 8. Use the AI assistant
1. Open **AI assistant** and create a token. Copy it immediately; it is shown once.
2. Connect Claude (see `docs/MCP_SETUP.md`) with the token.
3. Ask in plain language, for example:
   - "How much did I spend on fertilizer this season?"
   - "Record 40 kg of tomato sold today at 55 taka per kg."
   - "Which plot made the most profit?"
4. To stop access, delete the token on the same page.

## 9. Good to know
Your data is private: other farmers cannot see it. Deleting a plot also deletes its crops, expenses and sales. Log out when using a shared computer.

## 10. Troubleshooting
- Cannot log in 10 times in a minute: wait one minute.
- AI says unauthorized: the token was revoked or mistyped; create a new one.
