<?php

namespace App\Mcp\Tools;

use App\Services\ProfitService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Name('profit_summary')]
#[Description('Income, expenses and profit (BDT) for the whole farm, or for one plot, one crop or one season. Seasons also list a per-crop breakdown. Pass at most one of plot_id, crop_id, season.')]
#[IsReadOnly]
class ProfitSummaryTool extends Tool
{
    public function handle(Request $request, ProfitService $profit): Response
    {
        $user = $request->user();

        $data = $request->validate([
            'plot_id' => ['nullable', 'integer', Rule::exists('plots', 'id')->where('user_id', $user->id)],
            'crop_id' => ['nullable', 'integer', Rule::exists('crops', 'id')->where('user_id', $user->id)],
            'season' => ['nullable', 'string', 'max:60', Rule::exists('crops', 'season')->where('user_id', $user->id)],
        ], [
            'plot_id.exists' => 'Unknown plot id. Use list_plots.',
            'crop_id.exists' => 'Unknown crop id. Use list_crops.',
            'season.exists' => 'No crops found for that season. Use list_crops to see seasons.',
        ]);

        if (count(array_filter($data)) > 1) {
            return Response::error('Pass at most one of plot_id, crop_id or season.');
        }

        if (! empty($data['crop_id'])) {
            $crop = $user->crops()->with('plot')->findOrFail($data['crop_id']);
            $result = ['scope' => "crop: {$crop->name} ({$crop->season}) on {$crop->plot->name}"] + $profit->forCrop($crop);
        } elseif (! empty($data['plot_id'])) {
            $plot = $user->plots()->findOrFail($data['plot_id']);
            $result = ['scope' => "plot: {$plot->name}"] + $profit->forPlot($plot);
        } elseif (! empty($data['season'])) {
            $rows = $profit->byCrop($user, $data['season']);
            $result = [
                'scope' => "season: {$data['season']}",
                'income' => round(collect($rows)->sum('income'), 2),
                'expenses' => round(collect($rows)->sum('expenses'), 2),
                'profit' => round(collect($rows)->sum('profit'), 2),
                'crops' => collect($rows)->map(fn ($r) => [
                    'crop_id' => $r['crop']->id, 'crop' => $r['crop']->name, 'plot' => $r['crop']->plot->name,
                    'income' => $r['income'], 'expenses' => $r['expenses'], 'profit' => $r['profit'],
                ])->all(),
            ];
        } else {
            $result = ['scope' => 'whole farm'] + $profit->forUser($user)
                + ['expenses_by_category' => $profit->expensesByCategory($user)];
        }

        return Response::json($result + ['currency' => 'BDT']);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'plot_id' => $schema->integer()->description('Limit to this plot (from list_plots).'),
            'crop_id' => $schema->integer()->description('Limit to this crop (from list_crops).'),
            'season' => $schema->string()->description('Limit to a season such as "Aman 2026".'),
        ];
    }
}
