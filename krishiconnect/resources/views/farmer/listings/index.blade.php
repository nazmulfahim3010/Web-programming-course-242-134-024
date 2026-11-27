@extends('layouts.app')
@section('title', 'My listings')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">My listings</h3>
    <a href="{{ route('farmer.listings.create') }}" class="btn btn-amber"><i class="bi bi-plus-lg"></i> Add New Product</a>
</div>
<div class="table-responsive">
    <table class="table table-kc table-hover align-middle bg-white">
        <thead><tr><th>Product</th><th>Category</th><th>Quantity</th><th>Price</th><th>Requests</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($listings as $listing)
            <tr>
                <td><a href="{{ route('listings.show', $listing) }}" class="fw-semibold text-decoration-none">{{ $listing->title }}</a></td>
                <td>{{ $listing->category->name }}</td>
                <td>{{ rtrim(rtrim($listing->quantity, '0'), '.') }} {{ $listing->unit }}</td>
                <td>&#2547;{{ number_format($listing->expected_price, 2) }}</td>
                <td>{{ $listing->purchase_requests_count }}</td>
                <td><x-status-badge :status="$listing->status" /></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('farmer.listings.edit', $listing) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('farmer.listings.destroy', $listing) }}" class="d-inline" data-confirm="Delete this listing? Listings with requests are deactivated instead.">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">You have no listings yet. <a href="{{ route('farmer.listings.create') }}">Add your first product</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $listings->links() }}
@endsection
