@php($e = $expense ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label for="plot_id" class="form-label">Plot</label>
        <select id="plot_id" name="plot_id" class="form-select @error('plot_id') is-invalid @enderror" required data-crop-filter="#crop_id">
            @foreach ($plots as $plot)
                <option value="{{ $plot->id }}" @selected((int) old('plot_id', $e?->plot_id ?? ($selectedPlot ?? 0)) === $plot->id)>{{ $plot->name }}</option>
            @endforeach
        </select>
        @error('plot_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="crop_id" class="form-label">Crop <span class="text-muted small">(optional)</span></label>
        <select id="crop_id" name="crop_id" class="form-select @error('crop_id') is-invalid @enderror">
            <option value="">General plot expense</option>
            @foreach ($crops as $crop)
                <option value="{{ $crop->id }}" data-plot="{{ $crop->plot_id }}" @selected((int) old('crop_id', $e?->crop_id) === $crop->id)>{{ $crop->name }} ({{ $crop->season }})</option>
            @endforeach
        </select>
        @error('crop_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="category" class="form-label">Category</label>
        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
            @foreach (\App\Models\Expense::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $e?->category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="amount" class="form-label">Amount (BDT)</label>
        <input type="number" step="0.01" min="0" id="amount" name="amount" value="{{ old('amount', $e?->amount) }}" class="form-control @error('amount') is-invalid @enderror" required>
        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="spent_on" class="form-label">Date</label>
        <input type="date" id="spent_on" name="spent_on" max="{{ now()->toDateString() }}" value="{{ old('spent_on', $e?->spent_on?->toDateString() ?? now()->toDateString()) }}" class="form-control @error('spent_on') is-invalid @enderror" required>
        @error('spent_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label">Description <span class="text-muted small">(optional)</span></label>
        <input id="description" name="description" value="{{ old('description', $e?->description) }}" class="form-control @error('description') is-invalid @enderror">
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
