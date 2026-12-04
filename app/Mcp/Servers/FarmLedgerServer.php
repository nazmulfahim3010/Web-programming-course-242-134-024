<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\SeasonalReviewPrompt;
use App\Mcp\Resources\FarmOverviewResource;
use App\Mcp\Tools\AddExpenseTool;
use App\Mcp\Tools\ListCropsTool;
use App\Mcp\Tools\ListPlotsTool;
use App\Mcp\Tools\ProfitSummaryTool;
use App\Mcp\Tools\RecordHarvestTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('FarmLedger')]
#[Version('1.0.0')]
#[Instructions(<<<'TEXT'
FarmLedger is a farm record book for small farmers in Bangladesh. Use these tools to read and
update the signed-in farmer's own plots, crops, expenses and harvest sales. All amounts are in
Bangladeshi taka (BDT). Dates use the YYYY-MM-DD format. Look up plots and crops first so you can
refer to them by id, and never invent ids.
TEXT)]
class FarmLedgerServer extends Server
{
    protected array $tools = [
        ListPlotsTool::class,
        ListCropsTool::class,
        AddExpenseTool::class,
        RecordHarvestTool::class,
        ProfitSummaryTool::class,
    ];

    protected array $resources = [
        FarmOverviewResource::class,
    ];

    protected array $prompts = [
        SeasonalReviewPrompt::class,
    ];
}
