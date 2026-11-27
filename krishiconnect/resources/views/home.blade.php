@extends('layouts.app')
@section('title', 'Home')

@section('hero')
<section class="hero">
    <div class="container text-center">
        <h1 class="display-5">Connecting Farmers Directly to Buyers</h1>
        <p class="lead mb-4">Find fresh produce from farmers across Bangladesh, or list what you grow.</p>
        <form action="{{ route('listings.index') }}" method="GET" class="row g-2 justify-content-center">
            <div class="col-12 col-md-6 col-lg-5">
                <input type="search" name="q" class="form-control form-control-lg" placeholder="Search rice, mango, potato..." aria-label="Search products">
            </div>
            <div class="col-auto"><button class="btn btn-amber btn-lg" type="submit"><i class="bi bi-search"></i> Search</button></div>
        </form>
        @guest
        <div class="mt-4">
            <a href="{{ route('register') }}" class="btn btn-light me-2">Register</a>
            <a href="{{ route('listings.index') }}" class="btn btn-outline-light">Browse Products</a>
        </div>
        @endguest
    </div>
</section>
@endsection

@section('content')
<section class="mb-5">
    <h4 class="mb-3">Browse by category</h4>
    <div class="d-flex flex-wrap gap-2">
        @foreach($categories as $category)
            <a class="category-chip" href="{{ route('listings.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
        @endforeach
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Recently added</h4>
        <a href="{{ route('listings.index') }}">View all &rarr;</a>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        @forelse($recent as $listing)
            <div class="col"><x-listing-card :listing="$listing" /></div>
        @empty
            <div class="col-12 text-muted">No products have been listed yet.</div>
        @endforelse
    </div>
</section>

<section class="section-light rounded-4 p-4 p-md-5">
    <h4 class="text-center mb-4">How it works</h4>
    <div class="row g-4">
        <div class="col-md-6">
            <h5><i class="bi bi-tree text-success"></i> For farmers</h5>
            <ol class="mb-0">
                <li>Register as a farmer.</li>
                <li>List your product with quantity, expected price and photos.</li>
                <li>Receive purchase requests and accept or reject them.</li>
                <li>Share contact details with the accepted buyer and finalise the deal.</li>
            </ol>
        </div>
        <div class="col-md-6">
            <h5><i class="bi bi-shop text-success"></i> For buyers</h5>
            <ol class="mb-0">
                <li>Register as a buyer.</li>
                <li>Search and filter products by category and location.</li>
                <li>Send a purchase request with the quantity you need.</li>
                <li>Track the status and get the farmer's contact once accepted.</li>
            </ol>
        </div>
    </div>
</section>
@endsection
