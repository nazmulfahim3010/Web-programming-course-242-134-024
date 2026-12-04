@php($h = $harvest ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label for="crop_id" class="form-label">Crop</label>
        <select id="crop_id" name="crop_id" class="form-select @error('crop_id') is-invalid @enderror" required>
            @foreach ($crops as $crop)
                <option value="{{ $crop->id }}" @selected((int) old('crop_id', $h?->crop_id ?? ($selectedCrop ?? 0)) === $crop->id)>{{ $crop->name }} - {{ $crop->plot->name }} ({{ $crop->season }})</option>
            @endforeach
        </select>
        @error('crop_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="harvested_on" class="form-label">Harvest / sale date</label>
        <input type="date" id="harvested_on" name="harvested_on" max="{{ now()->toDateString() }}" value="{{ old('harvested_on', $h?->harvested_on?->toDateString() ?? now()->toDateString()) }}" class="form-control @error('harvested_on') is-invalid @enderror" required>
        @error('harvested_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 col-6">
        <label for="quantity" class="form-label">Quantity</label>
        <input type="number" step="0.01" min="0" id="quantity" name="quantity" value="{{ old('quantity', $h?->quantity) }}" class="form-control @error('quantity') is-invalid @enderror" required>
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 col-6">
        <label for="unit" class="form-label">Unit</label>
        <select id="unit" name="unit" class="form-select @error('unit') is-invalid @enderror">
            @foreach (\App\Models\Harvest::UNITS as $value => $label)
                <option value="{{ $value }}" @selected(old('unit', $h?->unit ?? 'kg') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="price_per_unit" class="form-label">Price per unit (BDT)</label>
        <input type="number" step="0.01" min="0" id="price_per_unit" name="price_per_unit" value="{{ old('price_per_unit', $h?->price_per_unit) }}" class="form-control @error('price_per_unit') is-invalid @enderror" required>
        @error('price_per_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="buyer_name" class="form-label">Buyer <span class="text-muted small">(optional)</span></label>
        <input id="buyer_name" name="buyer_name" value="{{ old('buyer_name', $h?->buyer_name) }}" class="form-control @error('buyer_name') is-invalid @enderror">
        @error('buyer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="notes" class="form-label">Notes <span class="text-muted small">(optional)</span></label>
        <input id="notes" name="notes" value="{{ old('notes', $h?->notes) }}" class="form-control @error('notes') is-invalid @enderror">
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @unless ($h)
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="mark_harvested" value="1" id="mark_harvested" @checked(old('mark_harvested'))>
                <label class="form-check-label" for="mark_harvested">Mark this crop as harvested</label>
            </div>
        </div>
    @endunless
</div>
