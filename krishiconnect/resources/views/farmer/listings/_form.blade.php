@php($divisions = \App\Support\Locations::DIVISIONS)
@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="title">Product title</label>
        <input id="title" name="title" value="{{ old('title', $listing->title) }}" class="form-control @error('title') is-invalid @enderror" required maxlength="150">
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="category_id">Category</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $listing->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $listing->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="quantity">Quantity</label>
        <input type="number" step="0.01" min="0.01" id="quantity" name="quantity" value="{{ old('quantity', $listing->quantity) }}" class="form-control @error('quantity') is-invalid @enderror" required>
        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="unit">Unit</label>
        <select id="unit" name="unit" class="form-select @error('unit') is-invalid @enderror" required>
            @foreach(\App\Models\Listing::UNITS as $unit)
                <option value="{{ $unit }}" @selected(old('unit', $listing->unit) === $unit)>{{ $unit }}</option>
            @endforeach
        </select>
        @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="expected_price">Expected price / unit (&#2547;)</label>
        <input type="number" step="0.01" min="0.01" id="expected_price" name="expected_price" value="{{ old('expected_price', $listing->expected_price) }}" class="form-control @error('expected_price') is-invalid @enderror" required>
        @error('expected_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label" for="min_order_quantity">Min. order (optional)</label>
        <input type="number" step="0.01" min="0.01" id="min_order_quantity" name="min_order_quantity" value="{{ old('min_order_quantity', $listing->min_order_quantity) }}" class="form-control @error('min_order_quantity') is-invalid @enderror">
        @error('min_order_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="division">Division</label>
        <select id="division" name="division" class="form-select @error('division') is-invalid @enderror" data-district-target="#district" required>
            <option value="">Select division</option>
            @foreach(array_keys($divisions) as $d)
                <option value="{{ $d }}" @selected(old('division', $listing->division ?? auth()->user()->division) === $d)>{{ $d }}</option>
            @endforeach
        </select>
        @error('division')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="district">District</label>
        <select id="district" name="district" class="form-select @error('district') is-invalid @enderror" data-selected="{{ old('district', $listing->district ?? auth()->user()->district) }}" required>
            <option value="">Select district</option>
        </select>
        @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label" for="available_from">Available / harvest date</label>
        <input type="date" id="available_from" name="available_from" value="{{ old('available_from', optional($listing->available_from)->toDateString()) }}" class="form-control @error('available_from') is-invalid @enderror" required>
        @error('available_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label" for="pickup_address">Pickup address (optional)</label>
        <input id="pickup_address" name="pickup_address" value="{{ old('pickup_address', $listing->pickup_address) }}" class="form-control @error('pickup_address') is-invalid @enderror">
        @error('pickup_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if($listing->exists)
    <div class="col-md-4">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select" @disabled($listing->status === 'suspended')>
            @foreach(['active' => 'Active', 'sold_out' => 'Sold out', 'inactive' => 'Inactive'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $listing->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if($listing->status === 'suspended')
            <div class="form-text text-danger">Suspended by an administrator.</div>
            <input type="hidden" name="status" value="inactive">
        @endif
    </div>
    @endif

    <div class="col-12">
        <label class="form-label" for="images">Images (up to 4 &mdash; JPG, PNG or WebP, max 2 MB each)</label>
        <input type="file" id="images" name="images[]" accept=".jpg,.jpeg,.png,.webp" multiple class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" data-image-preview="#image-previews" data-max-files="4">
        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @foreach($errors->get('images.*') as $messages)<div class="invalid-feedback d-block">{{ $messages[0] }}</div>@endforeach
        <div id="image-previews" class="d-flex flex-wrap gap-2 mt-2"></div>
    </div>

    @if($listing->exists && $listing->images->isNotEmpty())
    <div class="col-12">
        <label class="form-label">Current images</label>
        <div class="d-flex flex-wrap gap-3">
            @foreach($listing->images as $image)
                <div class="text-center small">
                    <img src="{{ $image->url() }}" class="preview-thumb" alt="">
                    <div class="form-check mt-1"><input class="form-check-input" type="radio" name="primary_image" value="{{ $image->id }}" id="p{{ $image->id }}" @checked($image->is_primary)><label class="form-check-label" for="p{{ $image->id }}">Primary</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $image->id }}" id="r{{ $image->id }}"><label class="form-check-label text-danger" for="r{{ $image->id }}">Remove</label></div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@push('scripts')
<script>window.KC_DIVISIONS = @json($divisions);</script>
@endpush
