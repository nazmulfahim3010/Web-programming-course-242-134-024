@extends('layouts.app')
@section('title', 'Harvests & sales')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Harvests &amp; sales</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('export.harvests') }}"><i class="bi bi-download"></i> CSV</a>
        <a class="btn btn-amber" href="{{ route('harvests.create') }}"><i class="bi bi-plus-lg"></i> Record harvest</a>
    </div>
</div>

<div class="card stat-card mb-3"><div class="card-body">
    <div class="text-muted small">Total income from sales</div>
    <div class="stat-value">&#2547;{{ number_format($income, 2) }}</div>
</div></div>

@forelse ($harvests as $harvest)
    @if ($loop->first)
    <div class="table-responsive card"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Date</th><th>Crop / plot</th><th class="text-end">Quantity</th><th class="text-end">Price</th><th class="text-end">Total</th><th>Buyer</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
    @endif
            <tr>
                <td>{{ $harvest->harvested_on->format('d M Y') }}</td>
                <td><a class="text-decoration-none fw-semibold" href="{{ route('crops.show', $harvest->crop) }}">{{ $harvest->crop->name }}</a>
                    <span class="text-muted small">/ {{ $harvest->plot->name }}</span></td>
                <td class="text-end">{{ rtrim(rtrim($harvest->quantity, '0'), '.') }} {{ $harvest->unit }}</td>
                <td class="text-end">&#2547;{{ number_format($harvest->price_per_unit, 2) }}</td>
                <td class="text-end fw-semibold">&#2547;{{ number_format($harvest->total(), 2) }}</td>
                <td>{{ $harvest->buyer_name ?? '-' }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('harvests.edit', $harvest) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('harvests.destroy', $harvest) }}" data-confirm="Delete this record?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
    @if ($loop->last)
        </tbody></table></div>
    @endif
@empty
    <div class="card"><div class="card-body text-center text-muted py-5">
        No harvests recorded yet. <a href="{{ route('harvests.create') }}">Record your first harvest</a>.
    </div></div>
@endforelse

<div class="mt-3">{{ $harvests->links() }}</div>
@endsection
