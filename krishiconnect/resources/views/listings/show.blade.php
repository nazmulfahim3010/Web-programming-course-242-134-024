@extends('layouts.app')
@section('title', $listing->title)
@section('content')
@php($u = auth()->user())
<nav aria-label="breadcrumb"><ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('listings.index') }}">Products</a></li>
    <li class="breadcrumb-item"><a href="{{ route('listings.index', ['category' => $listing->category_id]) }}">{{ $listing->category->name }}</a></li>
    <li class="breadcrumb-item active">{{ $listing->title }}</li>
</ol></nav>

@unless($listing->isActive())
    <div class="alert alert-warning">This listing is currently <strong>{{ $listing->statusLabel() }}</strong> and is not visible in the public catalogue.</div>
@endunless

<div class="row g-4">
    <div class="col-lg-6">
        @if($listing->images->isNotEmpty())
            <img id="galleryMain" src="{{ ($listing->primaryImage ?? $listing->images->first())->url() }}" class="gallery-main mb-2" alt="{{ $listing->title }}">
            <div class="d-flex gap-2 flex-wrap">
                @foreach($listing->images as $image)
                    <img src="{{ $image->url() }}" class="gallery-thumb {{ $image->is_primary ? 'active' : '' }}" data-gallery-thumb alt="Image {{ $loop->iteration }}">
                @endforeach
            </div>
        @else
            <div class="thumb-placeholder rounded-4" style="font-size:4rem"><i class="bi bi-image"></i></div>
        @endif
    </div>

    <div class="col-lg-6">
        <span class="badge bg-light text-success border">{{ $listing->category->name }}</span>
        <h2 class="mt-2">{{ $listing->title }}</h2>
        <div class="fs-3 price mb-3">&#2547;{{ number_format($listing->expected_price, 2) }} <small class="text-muted fs-6 fw-normal">expected price / {{ $listing->unit }}</small></div>

        <ul class="list-unstyled mb-3">
            <li><i class="bi bi-box-seam text-success"></i> <strong>Available:</strong> {{ rtrim(rtrim($listing->quantity, '0'), '.') }} {{ $listing->unit }}</li>
            @if($listing->min_order_quantity)<li><i class="bi bi-cart-check text-success"></i> <strong>Minimum order:</strong> {{ rtrim(rtrim($listing->min_order_quantity, '0'), '.') }} {{ $listing->unit }}</li>@endif
            <li><i class="bi bi-geo-alt text-success"></i> <strong>Location:</strong> {{ $listing->district }}, {{ $listing->division }}@if($listing->pickup_address) &mdash; {{ $listing->pickup_address }}@endif</li>
            <li><i class="bi bi-calendar-event text-success"></i> <strong>Available from:</strong> {{ $listing->available_from->format('d M Y') }}</li>
        </ul>

        {{-- Escaped output: Blade {{ }} prevents XSS in descriptions (TC-20) --}}
        <p style="white-space: pre-line">{{ $listing->description }}</p>

        <div class="card border-0 section-light mb-3">
            <div class="card-body">
                <h6 class="mb-2"><i class="bi bi-person-badge"></i> Farmer information</h6>
                <div class="fw-semibold">{{ $listing->farmer->name }}</div>
                <div class="small text-muted">{{ $listing->farmer->district }}@if($listing->farmer->division), {{ $listing->farmer->division }}@endif</div>
                @if($listing->farmer->bio)<p class="small mb-0 mt-1">{{ $listing->farmer->bio }}</p>@endif
                @if($contactVisible)
                    <hr>
                    <div class="text-success fw-semibold"><i class="bi bi-unlock"></i> Contact details (request accepted)</div>
                    <div><i class="bi bi-telephone"></i> {{ $listing->farmer->phone }}</div>
                    <div><i class="bi bi-envelope"></i> {{ $listing->farmer->email }}</div>
                @endif
            </div>
        </div>

        {{-- Role-aware action area --}}
        @guest
            <div class="alert alert-info"><a href="{{ route('login') }}">Log in</a> as a buyer to send a purchase request.</div>
        @else
            @if($u->isFarmer() && $u->id === $listing->user_id)
                <a href="{{ route('farmer.listings.edit', $listing) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit listing</a>
            @elseif($u->isBuyer() && $listing->isActive())
                @if($myRequest && $myRequest->status === 'pending')
                    <div class="alert alert-warning mb-0">You already have a <strong>pending</strong> request for this product ({{ rtrim(rtrim($myRequest->requested_quantity, '0'), '.') }} {{ $listing->unit }}). <a href="{{ route('buyer.requests.index') }}">View my requests</a></div>
                @else
                    <div class="card border-success">
                        <div class="card-body">
                            <h5 class="mb-3">Send a purchase request</h5>
                            <form method="POST" action="{{ route('buyer.requests.store', $listing) }}" data-once>
                                @csrf
                                <div class="mb-3">
                                    <label for="requested_quantity" class="form-label">Quantity ({{ $listing->unit }})</label>
                                    <input type="number" step="0.01" min="0.01" max="{{ $listing->quantity }}" id="requested_quantity" name="requested_quantity" value="{{ old('requested_quantity', $listing->min_order_quantity) }}" class="form-control @error('requested_quantity') is-invalid @enderror" required>
                                    @error('requested_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="mb-3">
                                    <label for="buyer_message" class="form-label">Message (optional)</label>
                                    <textarea id="buyer_message" name="buyer_message" rows="3" maxlength="1000" class="form-control @error('buyer_message') is-invalid @enderror">{{ old('buyer_message') }}</textarea>
                                    @error('buyer_message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <button class="btn btn-primary" type="submit"><i class="bi bi-send"></i> Send request</button>
                            </form>
                        </div>
                    </div>
                @endif
            @endif

            @can('report', $listing)
                <button class="btn btn-link text-danger px-0 mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#reportBox"><i class="bi bi-flag"></i> Report this listing</button>
                <div class="collapse {{ $errors->has('reason') ? 'show' : '' }}" id="reportBox">
                    <form method="POST" action="{{ route('reports.store', $listing) }}" class="card card-body border-danger" data-once>
                        @csrf
                        <div class="mb-2">
                            <label class="form-label" for="reason">Reason</label>
                            <select name="reason" id="reason" class="form-select @error('reason') is-invalid @enderror" required>
                                <option value="">Select a reason</option>
                                @foreach(\App\Models\Report::REASONS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('reason') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label" for="report_description">Details (optional)</label>
                            <textarea name="description" id="report_description" rows="2" maxlength="1000" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <button class="btn btn-danger btn-sm" type="submit">Submit report</button>
                    </form>
                </div>
            @endcan
        @endguest
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-gallery-thumb]').forEach(function (t) {
        t.addEventListener('click', function () {
            document.getElementById('galleryMain').src = t.src;
            document.querySelectorAll('[data-gallery-thumb]').forEach(function (x) { x.classList.remove('active'); });
            t.classList.add('active');
        });
    });
</script>
@endpush
