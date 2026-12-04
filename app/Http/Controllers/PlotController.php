<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlotRequest;
use App\Models\Plot;
use App\Services\ProfitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PlotController extends Controller
{
    public function index(Request $request)
    {
        $plots = $request->user()->plots()->orderBy('name')->paginate(12);

        return view('plots.index', compact('plots'));
    }

    public function create()
    {
        return view('plots.create');
    }

    public function store(PlotRequest $request)
    {
        $request->user()->plots()->create($request->validated());

        return redirect()->route('plots.index')->with('success', 'Plot added.');
    }

    public function show(Plot $plot, ProfitService $profit)
    {
        Gate::authorize('view', $plot);

        return view('plots.show', [
            'plot' => $plot,
            'crops' => $plot->crops()->latest('planted_on')->get(),
            'recentExpenses' => $plot->expenses()->latest('spent_on')->latest('id')->limit(5)->get(),
            'totalExpenses' => $plot->expenses()->sum('amount'),
            'profit' => $profit->forPlot($plot),
        ]);
    }

    public function edit(Plot $plot)
    {
        Gate::authorize('update', $plot);

        return view('plots.edit', compact('plot'));
    }

    public function update(PlotRequest $request, Plot $plot)
    {
        Gate::authorize('update', $plot);

        $plot->update($request->validated());

        return redirect()->route('plots.show', $plot)->with('success', 'Plot updated.');
    }

    public function destroy(Plot $plot)
    {
        Gate::authorize('delete', $plot);

        $plot->delete();

        return redirect()->route('plots.index')->with('success', 'Plot deleted.');
    }
}
