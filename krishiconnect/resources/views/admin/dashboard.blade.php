@extends('layouts.app')
@section('title', 'Admin dashboard')
@section('content')
<h3 class="mb-4">Administration</h3>
<div class="row g-3 mb-4">
    @foreach($stats as $label => $value)
        <div class="col-6 col-lg-4"><div class="card stat-card {{ $label === 'Open reports' ? 'amber' : '' }}"><div class="card-body">
            <div class="text-muted small">{{ $label }}</div><div class="stat-number">{{ $value }}</div>
        </div></div></div>
    @endforeach
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Open reports</h5>
    <a href="{{ route('admin.reports.index') }}">Review all &rarr;</a>
</div>
<div class="table-responsive">
    <table class="table table-kc align-middle bg-white">
        <thead><tr><th>Listing</th><th>Reason</th><th>Reported by</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($reports as $r)
            <tr>
                <td><a class="text-decoration-none" href="{{ route('listings.show', $r->listing) }}">{{ $r->listing->title }}</a></td>
                <td>{{ $r->reasonLabel() }}</td><td>{{ $r->reporter->name }}</td><td>{{ $r->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-3">No open reports.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="row g-3 mt-2">
    <div class="col-md-4"><a class="btn btn-outline-primary w-100" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Manage users</a></div>
    <div class="col-md-4"><a class="btn btn-outline-primary w-100" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> Manage categories</a></div>
    <div class="col-md-4"><a class="btn btn-outline-primary w-100" href="{{ route('admin.listings.index') }}"><i class="bi bi-shield-check"></i> Moderate listings</a></div>
</div>
@endsection
