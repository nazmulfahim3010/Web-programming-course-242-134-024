@extends('layouts.app')
@section('title', 'Browse Products')
@section('content')
<div class="row g-4">
    <aside class="col-lg-3">
        <button class="btn btn-outline-primary w-100 d-lg-none mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel" aria-expanded="false"><i class="bi bi-funnel"></i> Filters</button>
        <div class="collapse d-lg-block" id="filterPanel">
            <form method="GET" action="{{ route('listings.index') }}" id="filterForm" class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="q">Keyword</label>
                        <input type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Product name...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="category">Category</label>
                        <select id="category" name="category" class="form-select" data-autosubmit>
                            <option value="">All categories</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(($filters['category'] ?? '') == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="division">Division</label>
                        <select id="division" name="division" class="form-select" data-district-target="#district">
                            <option value="">All divisions</option>
                            @foreach(array_keys($divisions) as $d)
                                <option value="{{ $d }}" @selected(($filters['division'] ?? '') === $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="district">District</label>
                        <select id="district" name="district" class="form-select" data-selected="{{ $filters['district'] ?? '' }}" data-autosubmit>
                            <option value="">All districts</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6"><label class="form-label" for="min_price">Min &#2547;</label><input type="number" min="0" id="min_price" name="min_price" value="{{ $filters['min_price'] ?? '' }}" class="form-control"></div>
                        <div class="col-6"><label class="form-label" for="max_price">Max &#2547;</label><input type="number" min="0" id="max_price" name="max_price" value="{{ $filters['max_price'] ?? '' }}" class="form-control"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="sort">Sort by</label>
                        <select id="sort" name="sort" class="form-select" data-autosubmit>
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>Newest</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Price: high to low</option>
                        </select>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="submit">Apply filters</button>
                        <a href="{{ route('listings.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </aside>

    <section class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Products <small class="text-muted fs-6">({{ $listings->total() }} found)</small></h4>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
            @forelse($listings as $listing)
                <div class="col"><x-listing-card :listing="$listing" /></div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">
                        <i class="bi bi-search fs-1 text-success"></i>
                        <p class="mb-0 mt-2">No products match your search. Try changing or resetting the filters.</p>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $listings->links() }}</div>
    </section>
</div>
@endsection

@push('scripts')
<script>window.KC_DIVISIONS = @json($divisions);</script>
@endpush
