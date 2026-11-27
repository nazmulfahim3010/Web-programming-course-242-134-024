@extends('layouts.app')
@section('title', 'Purchase requests')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Purchase requests</h3>
    <div class="btn-group btn-group-sm">
        <a class="btn btn-outline-primary {{ !$status ? 'active' : '' }}" href="{{ route('farmer.requests.index') }}">All</a>
        @foreach(['pending','accepted','rejected','completed','cancelled'] as $s)
            <a class="btn btn-outline-primary {{ $status === $s ? 'active' : '' }}" href="{{ route('farmer.requests.index', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
        @endforeach
    </div>
</div>
@include('farmer.requests._table', ['requests' => $requests])
{{ $requests->links() }}
@endsection
