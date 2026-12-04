<?php

namespace App\Services;

use App\Models\Crop;
use App\Models\Expense;
use App\Models\Plot;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * Income, expenses and profit calculations shared by the web pages, the CSV export and (later)
 * the MCP tools. Income is the sum of quantity x price per unit over harvest/sale records.
 */
class ProfitService
{
    public function forUser(User $user): array
    {
        return $this->totals($user->expenses(), $user->harvests());
    }

    public function forPlot(Plot $plot): array
    {
        return $this->totals($plot->expenses(), $plot->harvests());
    }

    public function forCrop(Crop $crop): array
    {
        return $this->totals($crop->expenses(), $crop->harvests());
    }

    /**
     * One row per crop for a farmer, optionally limited to a season, with income, expenses and profit.
     *
     * @return list<array{crop: Crop, income: float, expenses: float, profit: float}>
     */
    public function byCrop(User $user, ?string $season = null): array
    {
        $crops = $user->crops()->with('plot')
            ->when($season, fn ($q, $s) => $q->where('season', $s))
            ->orderBy('season')->orderBy('name')->get();

        return $crops->map(fn (Crop $crop) => ['crop' => $crop] + $this->forCrop($crop))->all();
    }

    /**
     * Expense totals per category, largest first: ['Fertilizer' => 3200.0, ...].
     *
     * @return array<string, float>
     */
    public function expensesByCategory(User $user): array
    {
        return $user->expenses()
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get()
            ->mapWithKeys(fn ($row) => [(Expense::CATEGORIES[$row->category] ?? ucfirst($row->category)) => round((float) $row->total, 2)])
            ->all();
    }

    /**
     * Income and expenses for each of the last $months calendar months (oldest first).
     * Grouped in PHP so it works the same on MySQL and SQLite.
     *
     * @return list<array{month: string, income: float, expenses: float}>
     */
    public function monthly(User $user, int $months = 6): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);

        $rows = [];
        for ($i = 0; $i < $months; $i++) {
            $rows[$start->copy()->addMonths($i)->format('Y-m')] = ['income' => 0.0, 'expenses' => 0.0];
        }

        $user->harvests()->where('harvested_on', '>=', $start->toDateString())->get()
            ->each(function ($h) use (&$rows) {
                $key = $h->harvested_on->format('Y-m');
                if (isset($rows[$key])) {
                    $rows[$key]['income'] += (float) $h->quantity * (float) $h->price_per_unit;
                }
            });

        $user->expenses()->where('spent_on', '>=', $start->toDateString())->get()
            ->each(function ($e) use (&$rows) {
                $key = $e->spent_on->format('Y-m');
                if (isset($rows[$key])) {
                    $rows[$key]['expenses'] += (float) $e->amount;
                }
            });

        return collect($rows)->map(fn ($v, $month) => [
            'month' => \Carbon\Carbon::createFromFormat('Y-m-d', $month.'-01')->format('M Y'),
            'income' => round($v['income'], 2),
            'expenses' => round($v['expenses'], 2),
        ])->values()->all();
    }

    /** @return array{income: float, expenses: float, profit: float} */
    public function totals(Relation $expenses, Relation $harvests): array
    {
        $income = (float) $harvests->clone()->selectRaw('COALESCE(SUM(quantity * price_per_unit), 0) as total')->value('total');
        $spent = (float) $expenses->clone()->sum('amount');

        return [
            'income' => round($income, 2),
            'expenses' => round($spent, 2),
            'profit' => round($income - $spent, 2),
        ];
    }
}
