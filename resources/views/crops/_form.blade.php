@php($c = $crop ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label for="plot_id" class="form-label">Plot</label>
        <select id="plot_id" name="plot_id" class="form-select @error('plot_id') is-invalid @enderror" required>
            @foreach ($plots as $plot)
                <option value="{{ $plot->id }}" @selected((int) old('plot_id', $c?->plot_id ?? ($selectedPlot ?? 0)) === $plot->id)>{{ $plot->name }}</option>
            @endforeach
        </select>
        @error('plot_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="name" class="form-label">Crop</label>
        <input id="name" name="name" value="{{ old('name', $c?->name) }}" placeholder="e.g. Rice" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="variety" class="form-label">Variety <span class="text-muted small">(optional)</span></label>
        <input id="variety" name="variety" value="{{ old('variety', $c?->variety) }}" class="form-control @error('variety') is-invalid @enderror">
        @error('variety')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="season" class="form-label">Season</label>
        <input id="season" name="season" value="{{ old('season', $c?->season) }}" placeholder="e.g. Aman 2026" class="form-control @error('season') is-invalid @enderror" required>
        @error('season')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Crop::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $c?->status ?? 'growing') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="planted_on" class="form-label">Planted on</label>
        <input type="date" id="planted_on" name="planted_on" max="{{ now()->toDateString() }}" value="{{ old('planted_on', $c?->planted_on?->toDateString()) }}" class="form-control @error('planted_on') is-invalid @enderror" required>
        @error('planted_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="expected_harvest_on" class="form-label">Expected harvest <span class="text-muted small">(optional)</span></label>
        <input type="date" id="expected_harvest_on" name="expected_harvest_on" value="{{ old('expected_harvest_on', $c?->expected_harvest_on?->toDateString()) }}" class="form-control @error('expected_harvest_on') is-invalid @enderror">
        @error('expected_harvest_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="notes" class="form-label">Notes <span class="text-muted small">(optional)</span></label>
        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $c?->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
