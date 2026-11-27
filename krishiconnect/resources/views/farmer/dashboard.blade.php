@extends('layouts.app')
@section('title', 'Farmer dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="mb-0">Welcome, {{ auth()->user()->name }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('farmer.listings.create') }}" class="btn btn-amber"><i class="bi bi-plus-lg"></i> Add New Product</a>
        <a href="{{ route('farmer.requests.index') }}" class="btn btn-outline-primary">View all requests</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach([['Total listings', $stats['listings'], ''], ['Active listings', $stats['active'], ''], ['Pending requests', $stats['pending'], 'amber'], ['Accepted requests', $stats['accepted'], '']] as [$label, $value, $cls])
        <div class="col-6 col-lg-3">
            <div class="card stat-card {{ $cls }}"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="stat-number">{{ $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<h5>Recent purchase requests</h5>
@include('farmer.requests._table', ['requests' => $recentRequests])

<div class="d-flex justify-content-between align-items-center mt-4 mb-2">
    <h5 class="mb-0">My listings</h5>
    <a href="{{ route('farmer.listings.index') }}">Manage all &rarr;</a>
</div>
<div class="table-responsive">
    <table class="table table-kc align-middle bg-white">
        <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($listings as $l)
            <tr>
                <td>{{ $l->title }}</td><td>{{ $l->category->name }}</td>
                <td>&#2547;{{ number_format($l->expected_price, 2) }}/{{ $l->unit }}</td>
                <td><x-status-badge :status="$l->status" /></td>
                <td class="text-end"><a href="{{ route('farmer.listings.edit', $l) }}" class="btn btn-sm btn-outline-primary">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-3">No listings yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
