@extends('layouts.app')
@section('title', 'Buyer dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h3 class="mb-0">Welcome, {{ auth()->user()->name }}</h3>
    <a href="{{ route('listings.index') }}" class="btn btn-amber"><i class="bi bi-search"></i> Browse products</a>
</div>

<div class="row g-3 mb-4">
    @foreach($stats as $status => $count)
        <div class="col-6 col-md-4 col-lg">
            <div class="card stat-card {{ $status === 'pending' ? 'amber' : '' }}"><div class="card-body">
                <div class="text-muted small text-capitalize">{{ $status }}</div>
                <div class="stat-number">{{ $count }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <h5>My recent requests</h5>
        <div class="table-responsive">
            <table class="table table-kc align-middle bg-white">
                <thead><tr><th>Product</th><th>Farmer</th><th>Qty</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($requests as $r)
                    <tr>
                        <td><a class="text-decoration-none" href="{{ route('listings.show', $r->listing) }}">{{ $r->listing->title }}</a></td>
                        <td>{{ $r->listing->farmer->name }}</td>
                        <td>{{ rtrim(rtrim($r->requested_quantity, '0'), '.') }} {{ $r->listing->unit }}</td>
                        <td>{{ $r->created_at->format('d M') }}</td>
                        <td><span class="badge bg-{{ $r->badgeClass() }}">{{ ucfirst($r->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No requests yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <a href="{{ route('buyer.requests.index') }}">View all requests &rarr;</a>
    </div>
    <div class="col-lg-4">
        <h5>Recent notifications</h5>
        <div class="list-group shadow-sm">
            @forelse($notifications as $n)
                <a href="{{ route('notifications.show', $n) }}" class="list-group-item list-group-item-action small {{ $n->isUnread() ? 'fw-semibold' : '' }}">{{ $n->message }}<div class="text-muted fw-normal">{{ $n->created_at->diffForHumans() }}</div></a>
            @empty
                <div class="list-group-item text-muted small">Nothing new.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
