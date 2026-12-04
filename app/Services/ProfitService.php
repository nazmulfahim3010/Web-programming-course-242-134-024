<?php

namespace App\Services;

use App\Models\Crop;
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
