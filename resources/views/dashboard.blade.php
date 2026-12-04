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

<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">Plots</div>
            <div class="stat-value">{{ $plotCount }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">Crops growing</div>
            <div class="stat-value">{{ $cropCount }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">Total income</div>
            <div class="stat-value">&#2547;{{ number_format($profit['income'], 0) }}</div>
        </div></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">{{ $profit['profit'] >= 0 ? 'Net profit' : 'Net loss' }}</div>
            <div class="stat-value {{ $profit['profit'] >= 0 ? '' : 'text-danger' }}">&#2547;{{ number_format($profit['profit'], 0) }}</div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Income vs expenses (last 6 months)</div>
            <div class="card-body"><canvas id="monthlyChart" height="220" data-monthly="{{ json_encode($monthly) }}"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white fw-semibold">Expenses by category</div>
            <div class="card-body">
                @if (count($categories))
                    <canvas id="categoryChart" height="220" data-categories="{{ json_encode($categories) }}"></canvas>
                @else
                    <p class="text-muted mb-0">No expenses recorded yet.</p>
                @endif
            </div>
        </div>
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard-charts.js') }}"></script>
@endpush
