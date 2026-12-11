@extends('layouts.app')
@section('title', $plot->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $plot->name }}</h1>
    <div>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('plots.edit', $plot) }}">Edit</a>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('plots.index') }}">Back</a>
    </div>
</div>

@include('partials.profit-cards')

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Area</dt><dd class="col-sm-8">{{ $plot->areaLabel() }}</dd>
                    <dt class="col-sm-4">Location</dt><dd class="col-sm-8">{{ $plot->location ?? '-' }}</dd>
                    <dt class="col-sm-4">Soil type</dt><dd class="col-sm-8">{{ $plot->soil_type ?? '-' }}</dd>
                    <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{{ $plot->notes ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-muted small">Total spent on this plot</div>
            <div class="stat-value">&#2547;{{ number_format($totalExpenses, 2) }}</div>
            <a class="small" href="{{ route('expenses.index', ['plot_id' => $plot->id]) }}">View expenses</a>
        </div></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Crops on this plot</span>
        <a class="btn btn-sm btn-amber" href="{{ route('crops.create', ['plot_id' => $plot->id]) }}">Add crop</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($crops as $crop)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                    <a class="text-decoration-none fw-semibold" href="{{ route('crops.show', $crop) }}">{{ $crop->name }}</a>
                    <span class="text-muted small">{{ $crop->season }} &middot; planted {{ $crop->planted_on->format('d M Y') }}</span>
                </span>
                <span class="badge {{ $crop->badgeClass() }}">{{ \App\Models\Crop::STATUSES[$crop->status] }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">No crops on this plot yet.</li>
        @endforelse
    </ul>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Recent expenses</span>
        <a class="btn btn-sm btn-amber" href="{{ route('expenses.create', ['plot_id' => $plot->id]) }}">Record expense</a>
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($recentExpenses as $expense)
            <li class="list-group-item d-flex justify-content-between">
                <span>
                    <span class="badge bg-secondary">{{ $expense->categoryLabel() }}</span>
                    {{ $expense->description ?? '' }}
                    <span class="text-muted small">{{ $expense->spent_on->format('d M Y') }}</span>
                </span>
                <span>&#2547;{{ number_format($expense->amount, 2) }}</span>
            </li>
        @empty
            <li class="list-group-item text-muted">No expenses recorded for this plot.</li>
        @endforelse
    </ul>
</div>
@endsection
