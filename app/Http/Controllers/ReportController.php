<?php

namespace App\Http\Controllers;

use App\Services\ProfitService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function season(Request $request, ProfitService $profit)
    {
        $user = $request->user();

        $seasons = $user->crops()->distinct()->orderBy('season')->pluck('season');
        $season = $request->query('season');
        if ($season !== null && $season !== '' && ! $seasons->contains($season)) {
            abort(404);
        }

        $rows = $profit->byCrop($user, $season ?: null);
        $totals = [
            'income' => round(collect($rows)->sum('income'), 2),
            'expenses' => round(collect($rows)->sum('expenses'), 2),
            'profit' => round(collect($rows)->sum('profit'), 2),
        ];

        return view('reports.season', compact('seasons', 'season', 'rows', 'totals'));
    }
}
