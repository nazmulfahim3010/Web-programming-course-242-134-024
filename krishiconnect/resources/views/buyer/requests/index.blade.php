@extends('layouts.app')
@section('title', 'My requests')
@section('content')
<h3 class="mb-3">My purchase requests</h3>
<div class="table-responsive">
    <table class="table table-kc table-hover align-middle bg-white">
        <thead><tr><th>Product</th><th>Farmer</th><th>Quantity</th><th>Date</th><th>Status</th><th>Farmer's response</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @forelse($requests as $r)
            <tr>
                <td><a class="text-decoration-none fw-semibold" href="{{ route('listings.show', $r->listing) }}">{{ $r->listing->title }}</a></td>
                <td>{{ $r->listing->farmer->name }}
                    @if(in_array($r->status, ['accepted','completed']))
                        <div class="small text-success"><i class="bi bi-telephone"></i> {{ $r->listing->farmer->phone }}</div>
                    @endif
                </td>
                <td>{{ rtrim(rtrim($r->requested_quantity, '0'), '.') }} {{ $r->listing->unit }}</td>
                <td>{{ $r->created_at->format('d M Y') }}</td>
                <td><span class="badge bg-{{ $r->badgeClass() }}">{{ ucfirst($r->status) }}</span></td>
                <td class="small">{{ $r->farmer_response ?: '—' }}</td>
                <td class="text-end">
                    @if($r->status === 'pending')
                        <form method="POST" action="{{ route('buyer.requests.cancel', $r) }}" data-confirm="Cancel this request?">@csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No requests yet. <a href="{{ route('listings.index') }}">Browse products</a>.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $requests->links() }}
@endsection
