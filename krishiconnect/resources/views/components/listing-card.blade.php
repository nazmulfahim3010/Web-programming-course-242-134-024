@props(['listing'])
<div class="card card-listing">
    <a href="{{ route('listings.show', $listing) }}" class="text-decoration-none">
        @if($listing->thumbnailUrl())
            <img src="{{ $listing->thumbnailUrl() }}" class="thumb" alt="{{ $listing->title }}" loading="lazy">
        @else
            <div class="thumb-placeholder"><i class="bi bi-image"></i></div>
        @endif
    </a>
    <div class="card-body d-flex flex-column">
        <span class="badge bg-light text-success border align-self-start mb-2">{{ $listing->category->name }}</span>
        <h6 class="card-title mb-1"><a class="text-reset text-decoration-none" href="{{ route('listings.show', $listing) }}">{{ $listing->title }}</a></h6>
        <div class="price">&#2547;{{ number_format($listing->expected_price, 2) }} <small class="text-muted fw-normal">/ {{ $listing->unit }}</small></div>
        <div class="small text-muted mt-auto pt-2">
            <i class="bi bi-box-seam"></i> {{ rtrim(rtrim($listing->quantity, '0'), '.') }} {{ $listing->unit }}
            &middot; <i class="bi bi-geo-alt"></i> {{ $listing->district }}
        </div>
    </div>
</div>
