<?php

namespace App\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_plots')]
#[Description('List the signed-in farmer\'s plots (fields) with id, name, area, location and soil type. Call this first to get plot ids.')]
#[IsReadOnly]
class ListPlotsTool extends Tool
{
    public function handle(Request $request): Response
    {
        $plots = $request->user()->plots()->orderBy('name')->get()->map(fn ($plot) => [
            'id' => $plot->id,
            'name' => $plot->name,
            'area' => (float) $plot->area,
            'area_unit' => $plot->area_unit,
            'location' => $plot->location,
            'soil_type' => $plot->soil_type,
        ])->all();

        return Response::json(['count' => count($plots), 'plots' => $plots]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [];
    }
}
