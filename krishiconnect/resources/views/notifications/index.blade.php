@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Notifications</h3>
    <form method="POST" action="{{ route('notifications.readAll') }}">@csrf
        <button class="btn btn-sm btn-outline-primary" type="submit">Mark all as read</button>
    </form>
</div>
<div class="list-group shadow-sm">
    @forelse($notifications as $n)
        <a href="{{ route('notifications.show', $n) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-start {{ $n->isUnread() ? 'fw-semibold bg-light' : '' }}">
            <div>
                @if($n->isUnread())<span class="badge bg-warning text-dark me-1">New</span>@endif
                {{ $n->message }}
                <div class="small text-muted fw-normal">{{ $n->created_at->diffForHumans() }}</div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
        </a>
    @empty
        <div class="list-group-item text-center text-muted py-4">You have no notifications.</div>
    @endforelse
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
