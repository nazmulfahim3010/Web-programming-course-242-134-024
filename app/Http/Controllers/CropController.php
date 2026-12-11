<?php

namespace App\Http\Controllers;

use App\Http\Requests\CropRequest;
use App\Models\Crop;
use App\Services\ProfitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CropController extends Controller
{
    public function index(Request $request)
    {
        $crops = $request->user()->crops()->with('plot')->latest('planted_on')->paginate(12);

        return view('crops.index', compact('crops'));
    }

    public function create(Request $request)
    {
        $plots = $request->user()->plots()->orderBy('name')->get();

        if ($plots->isEmpty()) {
            return redirect()->route('plots.create')->with('warning', 'Add a plot before adding a crop.');
        }

        return view('crops.create', ['plots' => $plots, 'selectedPlot' => $request->integer('plot_id')]);
    }

    public function store(CropRequest $request)
    {
        $request->user()->crops()->create($request->validated());

        return redirect()->route('crops.index')->with('success', 'Crop added.');
    }

    public function show(Crop $crop, ProfitService $profit)
    {
        Gate::authorize('view', $crop);

        return view('crops.show', [
            'crop' => $crop->load('plot'),
            'profit' => $profit->forCrop($crop),
            'harvests' => $crop->harvests()->latest('harvested_on')->get(),
        ]);
    }

    public function edit(Request $request, Crop $crop)
    {
        Gate::authorize('update', $crop);

        return view('crops.edit', [
            'crop' => $crop,
            'plots' => $request->user()->plots()->orderBy('name')->get(),
        ]);
    }

    public function update(CropRequest $request, Crop $crop)
    {
        Gate::authorize('update', $crop);

        $crop->update($request->validated());

        // moving a crop to another plot must carry its sales and expenses along,
        // otherwise plot totals and profit would be wrong
        if ($crop->wasChanged('plot_id')) {
            $crop->harvests()->update(['plot_id' => $crop->plot_id]);
            $crop->expenses()->update(['plot_id' => $crop->plot_id]);
        }

        return redirect()->route('crops.show', $crop)->with('success', 'Crop updated.');
    }

    public function destroy(Crop $crop)
    {
        Gate::authorize('delete', $crop);

        $crop->delete();

        return redirect()->route('crops.index')->with('success', 'Crop deleted.');
    }
}
