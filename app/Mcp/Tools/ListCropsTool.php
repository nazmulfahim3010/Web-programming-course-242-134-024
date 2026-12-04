<?php

namespace App\Mcp\Tools;

use App\Models\Crop;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('list_crops')]
#[Description('List the farmer\'s crops with id, plot, season, planting date and status. Optionally filter by plot_id, season or status. Call this to get crop ids.')]
#[IsReadOnly]
class ListCropsTool extends Tool
{
    public function handle(Request $request): Response
    {
        $data = $request->validate([
            'plot_id' => ['nullable', 'integer'],
            'season' => ['nullable', 'string', 'max:60'],
            'status' => ['nullable', Rule::in(array_keys(Crop::STATUSES))],
        ]);

        $crops = $request->user()->crops()->with('plot')
            ->when($data['plot_id'] ?? null, fn ($q, $v) => $q->where('plot_id', $v))
            ->when($data['season'] ?? null, fn ($q, $v) => $q->where('season', $v))
            ->when($data['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->orderByDesc('planted_on')->get()
            ->map(fn (Crop $crop) => [
                'id' => $crop->id,
                'name' => $crop->name,
                'variety' => $crop->variety,
                'plot_id' => $crop->plot_id,
                'plot' => $crop->plot->name,
                'season' => $crop->season,
                'planted_on' => $crop->planted_on->toDateString(),
                'expected_harvest_on' => $crop->expected_harvest_on?->toDateString(),
                'status' => $crop->status,
            ])->all();

        return Response::json(['count' => count($crops), 'crops' => $crops]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'plot_id' => $schema->integer()->description('Only crops on this plot id.'),
            'season' => $schema->string()->description('Only crops of this season, e.g. "Aman 2026".'),
            'status' => $schema->string()->enum(array_keys(Crop::STATUSES))->description('growing, harvested or failed.'),
        ];
    }
}
