@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Reported listings</h3>
    <div class="btn-group btn-group-sm">
        @foreach(['open' => 'Open', 'dismissed' => 'Dismissed', 'action_taken' => 'Action taken', 'all' => 'All'] as $key => $label)
            <a class="btn btn-outline-primary {{ $status === $key ? 'active' : '' }}" href="{{ route('admin.reports.index', ['status' => $key]) }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

@forelse($reports as $r)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <a class="fw-semibold text-decoration-none" href="{{ route('listings.show', $r->listing) }}">{{ $r->listing->title }}</a>
                    <span class="text-muted small">by {{ $r->listing->farmer->name }}</span>
                    <x-status-badge :status="$r->listing->status" />
                </div>
                <x-status-badge :status="$r->status" />
            </div>
            <div class="mt-2"><strong>{{ $r->reasonLabel() }}</strong> &mdash; reported by {{ $r->reporter->name }} on {{ $r->created_at->format('d M Y') }}</div>
            @if($r->description)<p class="mb-2 text-muted">{{ $r->description }}</p>@endif

            @if($r->status === 'open')
                <form method="POST" action="{{ route('admin.reports.resolve', $r) }}" class="row g-2 align-items-end mt-1" data-once>
                    @csrf @method('PATCH')
                    <div class="col-md-5"><label class="form-label small mb-0" for="note{{ $r->id }}">Admin note</label><input id="note{{ $r->id }}" name="admin_note" class="form-control form-control-sm" maxlength="1000"></div>
                    <div class="col-md-4">
                        <label class="form-label small mb-0" for="act{{ $r->id }}">Action</label>
                        <select id="act{{ $r->id }}" name="action" class="form-select form-select-sm" required>
                            <option value="dismiss">Dismiss report</option>
                            <option value="suspend_listing">Suspend listing</option>
                            <option value="deactivate_user">Deactivate farmer account</option>
                        </select>
                    </div>
                    <div class="col-md-3"><button class="btn btn-sm btn-primary w-100" type="submit">Resolve</button></div>
                </form>
            @else
                <div class="small text-muted">Resolved by {{ $r->resolver?->name ?? '—' }}@if($r->admin_note): “{{ $r->admin_note }}”@endif</div>
            @endif
        </div>
    </div>
@empty
    <div class="alert alert-light border text-center">No reports in this view.</div>
@endforelse
{{ $reports->links() }}
@endsection
