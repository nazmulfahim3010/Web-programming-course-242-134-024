@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <div class="text-muted">{{ auth()->user()->farm_name ?: auth()->user()->name }}</div>
    </div>
    <a class="btn btn-amber" href="{{ route('plots.create') }}"><i class="bi bi-plus-lg"></i> Add plot</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">Plots</div>
            <div class="stat-value">{{ $plotCount }}</div>
        </div></div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white fw-semibold">Recently added plots</div>
    <ul class="list-group list-group-flush">
        @forelse ($recentPlots as $plot)
            <li class="list-group-item d-flex justify-content-between">
                <a class="text-decoration-none" href="{{ route('plots.show', $plot) }}">{{ $plot->name }}</a>
                <span class="text-muted">{{ $plot->areaLabel() }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">No plots yet. Add your first plot to get started.</li>
        @endforelse
    </ul>
</div>
@endsection
