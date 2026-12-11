<?php

namespace App\Http\Controllers;

use App\Http\Requests\HarvestRequest;
use App\Models\Crop;
use App\Models\Harvest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class HarvestController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->harvests();

        $income = (clone $query)->selectRaw('COALESCE(SUM(quantity * price_per_unit), 0) as total')->value('total');
        $harvests = $query->with(['crop', 'plot'])->latest('harvested_on')->latest('id')->paginate(15);

        return view('harvests.index', compact('harvests', 'income'));
    }

    public function create(Request $request)
    {
        $crops = $request->user()->crops()->with('plot')->orderBy('name')->get();

        if ($crops->isEmpty()) {
            return redirect()->route('crops.create')->with('warning', 'Add a crop before recording a harvest.');
        }

        return view('harvests.create', ['crops' => $crops, 'selectedCrop' => $request->integer('crop_id')]);
    }

    public function store(HarvestRequest $request)
    {
        $data = $request->validated();
        $crop = Crop::findOrFail($data['crop_id']);

        $request->user()->harvests()->create([
            ...collect($data)->except('mark_harvested')->all(),
            'plot_id' => $crop->plot_id,
        ]);

        if ($request->boolean('mark_harvested')) {
            $crop->update(['status' => 'harvested']);
        }

        return redirect()->route('harvests.index')->with('success', 'Harvest recorded.');
    }

    public function edit(Request $request, Harvest $harvest)
    {
        Gate::authorize('update', $harvest);

        return view('harvests.edit', [
            'harvest' => $harvest,
            'crops' => $request->user()->crops()->with('plot')->orderBy('name')->get(),
        ]);
    }

    public function update(HarvestRequest $request, Harvest $harvest)
    {
        Gate::authorize('update', $harvest);

        $data = collect($request->validated())->except('mark_harvested')->all();
        $data['plot_id'] = Crop::findOrFail($data['crop_id'])->plot_id;
        $harvest->update($data);

        return redirect()->route('harvests.index')->with('success', 'Harvest updated.');
    }

    public function destroy(Harvest $harvest)
    {
        Gate::authorize('delete', $harvest);

        $harvest->delete();

        return redirect()->route('harvests.index')->with('success', 'Harvest deleted.');
    }
}
