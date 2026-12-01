<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'plot_id' => ['nullable', 'integer'],
            'category' => ['nullable', Rule::in(array_keys(Expense::CATEGORIES))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = $request->user()->expenses()->filter($filters);

        $total = (clone $query)->sum('amount');
        $expenses = $query->with(['plot', 'crop'])->latest('spent_on')->latest('id')
            ->paginate(15)->withQueryString();
        $plots = $request->user()->plots()->orderBy('name')->get();

        return view('expenses.index', compact('expenses', 'total', 'plots', 'filters'));
    }

    public function create(Request $request)
    {
        $plots = $request->user()->plots()->orderBy('name')->get();

        if ($plots->isEmpty()) {
            return redirect()->route('plots.create')->with('warning', 'Add a plot before recording expenses.');
        }

        return view('expenses.create', $this->formData($request) + ['selectedPlot' => $request->integer('plot_id')]);
    }

    public function store(ExpenseRequest $request)
    {
        $request->user()->expenses()->create($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }

    public function edit(Request $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        return view('expenses.edit', $this->formData($request) + ['expense' => $expense]);
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }

    private function formData(Request $request): array
    {
        return [
            'plots' => $request->user()->plots()->orderBy('name')->get(),
            'crops' => $request->user()->crops()->orderBy('name')->get(),
        ];
    }
}
