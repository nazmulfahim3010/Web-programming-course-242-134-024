<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Name('seasonal_review')]
#[Description('Guides the assistant through an end-of-season review of the farm: results per crop, biggest costs, and practical suggestions for next season.')]
class SeasonalReviewPrompt extends Prompt
{
    public function handle(Request $request): Response
    {
        // one short line only, so the argument cannot smuggle extra instructions into the prompt
        $season = mb_substr(trim(preg_replace('/\s+/', ' ', (string) $request->get('season', ''))), 0, 60);
        $scope = $season !== '' ? "the season \"{$season}\"" : 'all seasons';

        return Response::text(<<<TEXT
Please run an end-of-season review of my farm for {$scope}. Work in this order:

1. Read the farmledger://overview resource and call list_plots and list_crops to understand what I grow and where.
2. Call profit_summary for {$scope} to get income, expenses and profit per crop (and once for the whole farm).
3. Call profit_summary without a season to see my expenses by category and find the biggest cost.

Then write a short, plain-language report (amounts in BDT):
- Which crops made a profit and which made a loss, with the numbers.
- The two or three biggest cost categories and whether they look high compared to the income.
- Three practical suggestions for next season (for example crop choice, input costs or selling time).

Only use numbers returned by the tools. If something is missing, say so instead of guessing. Do not change any records during the review.
TEXT);
    }

    /**
     * @return array<int, Argument>
     */
    public function arguments(): array
    {
        return [
            new Argument('season', 'Season to review, e.g. "Aman 2026". Leave empty to review everything.', required: false),
        ];
    }
}
