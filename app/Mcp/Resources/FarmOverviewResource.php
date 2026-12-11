<?php

namespace App\Mcp\Resources;

use App\Services\ProfitService;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Uri;
use Laravel\Mcp\Server\Resource;

#[Name('farm_overview')]
#[Uri('farmledger://overview')]
#[MimeType('text/markdown')]
#[Description('A snapshot of the signed-in farmer\'s farm: plots, growing crops, totals and the latest expenses and sales.')]
class FarmOverviewResource extends Resource
{
    public function handle(Request $request, ProfitService $profit): Response
    {
        $user = $request->user();
        $totals = $profit->forUser($user);

        $lines = [
            '# '.($user->farm_name ?: $user->name.'\'s farm'),
            '',
            '- Plots: '.$user->plots()->count(),
            '- Crops growing: '.$user->crops()->where('status', 'growing')->count(),
            '- Total income: '.number_format($totals['income'], 2).' BDT',
            '- Total expenses: '.number_format($totals['expenses'], 2).' BDT',
            '- Net '.($totals['profit'] >= 0 ? 'profit' : 'loss').': '.number_format($totals['profit'], 2).' BDT',
            '',
            '## Plots',
        ];

        foreach ($user->plots()->orderBy('name')->get() as $plot) {
            $lines[] = "- [{$plot->id}] {$plot->name} - {$plot->areaLabel()}".($plot->location ? ", {$plot->location}" : '');
        }

        $lines[] = '';
        $lines[] = '## Growing crops';
        $growing = $user->crops()->with('plot')->where('status', 'growing')->orderBy('planted_on')->get();
        foreach ($growing as $crop) {
            $lines[] = "- [{$crop->id}] {$crop->name} ({$crop->season}) on {$crop->plot->name}, planted {$crop->planted_on->toDateString()}";
        }
        if ($growing->isEmpty()) {
            $lines[] = '- none';
        }

        $lines[] = '';
        $lines[] = '## Latest expenses';
        $expenses = $user->expenses()->with('plot')->latest('spent_on')->latest('id')->limit(5)->get();
        foreach ($expenses as $e) {
            $lines[] = "- {$e->spent_on->toDateString()} {$e->categoryLabel()} {$e->amount} BDT ({$e->plot->name})".($e->description ? ": {$e->description}" : '');
        }
        if ($expenses->isEmpty()) {
            $lines[] = '- none';
        }

        $lines[] = '';
        $lines[] = '## Latest sales';
        $harvests = $user->harvests()->with('crop')->latest('harvested_on')->latest('id')->limit(5)->get();
        foreach ($harvests as $h) {
            $lines[] = "- {$h->harvested_on->toDateString()} {$h->crop->name}: {$h->quantity} {$h->unit} x {$h->price_per_unit} = {$h->total()} BDT";
        }
        if ($harvests->isEmpty()) {
            $lines[] = '- none';
        }

        return Response::text(implode("\n", $lines));
    }
}
