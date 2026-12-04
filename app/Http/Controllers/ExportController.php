<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Services\ProfitService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function expenses(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'plot_id' => ['nullable', 'integer'],
            'category' => ['nullable', Rule::in(array_keys(Expense::CATEGORIES))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $expenses = $request->user()->expenses()->filter($filters)
            ->with(['plot', 'crop'])->orderBy('spent_on')->orderBy('id')->get();

        return $this->csv('expenses.csv', ['Date', 'Plot', 'Crop', 'Category', 'Description', 'Amount (BDT)'],
            $expenses->map(fn ($e) => [
                $e->spent_on->toDateString(), $e->plot->name, $e->crop?->name, $e->categoryLabel(),
                $e->description, number_format($e->amount, 2, '.', ''),
            ])->all());
    }

    public function harvests(Request $request): StreamedResponse
    {
        $harvests = $request->user()->harvests()->with(['plot', 'crop'])->orderBy('harvested_on')->orderBy('id')->get();

        return $this->csv('harvests.csv', ['Date', 'Plot', 'Crop', 'Quantity', 'Unit', 'Price per unit (BDT)', 'Total (BDT)', 'Buyer'],
            $harvests->map(fn ($h) => [
                $h->harvested_on->toDateString(), $h->plot->name, $h->crop->name, $h->quantity, $h->unit,
                number_format($h->price_per_unit, 2, '.', ''), $h->total(), $h->buyer_name,
            ])->all());
    }

    public function report(Request $request, ProfitService $profit): StreamedResponse
    {
        $user = $request->user();
        $season = $request->query('season');
        if ($season && ! $user->crops()->where('season', $season)->exists()) {
            abort(404);
        }

        $rows = collect($profit->byCrop($user, $season ?: null))->map(fn ($r) => [
            $r['crop']->plot->name, $r['crop']->name, $r['crop']->season,
            number_format($r['income'], 2, '.', ''), number_format($r['expenses'], 2, '.', ''), number_format($r['profit'], 2, '.', ''),
        ])->all();

        return $this->csv('season-report.csv', ['Plot', 'Crop', 'Season', 'Income (BDT)', 'Expenses (BDT)', 'Profit (BDT)'], $rows);
    }

    /** Streams a UTF-8 CSV (with BOM so Excel shows Bangla text correctly). */
    private function csv(string $filename, array $header, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, array_map([$this, 'safeCell'], $row));
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops spreadsheet formula injection: a cell starting with = + - @ is prefixed with an apostrophe. */
    private function safeCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        // plain numbers (including negative profits) are safe and must stay numeric
        if (preg_match('/^-?\d+(\.\d+)?$/', $value)) {
            return $value;
        }

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
