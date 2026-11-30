@php($p = $plot ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Plot name</label>
        <input id="name" name="name" value="{{ old('name', $p?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3 col-6">
        <label for="area" class="form-label">Area</label>
        <input type="number" step="0.01" min="0" id="area" name="area" value="{{ old('area', $p?->area) }}" class="form-control @error('area') is-invalid @enderror" required>
        @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3 col-6">
        <label for="area_unit" class="form-label">Unit</label>
        <select id="area_unit" name="area_unit" class="form-select @error('area_unit') is-invalid @enderror">
            @foreach (\App\Models\Plot::AREA_UNITS as $value => $label)
                <option value="{{ $value }}" @selected(old('area_unit', $p?->area_unit ?? 'decimal') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('area_unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="location" class="form-label">Location <span class="text-muted small">(optional)</span></label>
        <input id="location" name="location" value="{{ old('location', $p?->location) }}" class="form-control @error('location') is-invalid @enderror">
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="soil_type" class="form-label">Soil type <span class="text-muted small">(optional)</span></label>
        <select id="soil_type" name="soil_type" class="form-select @error('soil_type') is-invalid @enderror">
            <option value="">-</option>
            @foreach (\App\Models\Plot::SOIL_TYPES as $soil)
                <option value="{{ $soil }}" @selected(old('soil_type', $p?->soil_type) === $soil)>{{ $soil }}</option>
            @endforeach
        </select>
        @error('soil_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="notes" class="form-label">Notes <span class="text-muted small">(optional)</span></label>
        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $p?->notes) }}</textarea>
        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
