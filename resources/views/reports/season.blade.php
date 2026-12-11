@extends('layouts.app')
@section('title', 'Season report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 mb-0">Season report</h1>
    <form method="GET" action="{{ route('reports.season') }}" class="d-flex gap-2">
        <select name="season" class="form-select form-select-sm" aria-label="Season">
            <option value="">All seasons</option>
            @foreach ($seasons as $s)
                <option value="{{ $s }}" @selected($season === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-primary" type="submit">Show</button>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('export.report', array_filter(['season' => $season])) }}"><i class="bi bi-download"></i> CSV</a>
    </form>
</div>

@include('partials.profit-cards', ['profit' => $totals])

@if (count($rows))
<div class="table-responsive card">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Crop</th><th>Plot</th><th>Season</th><th class="text-end">Income</th><th class="text-end">Expenses</th><th class="text-end">Profit</th></tr></thead>
        <tbody>
        @foreach ($rows as $row)
            <tr>
                <td><a class="text-decoration-none fw-semibold" href="{{ route('crops.show', $row['crop']) }}">{{ $row['crop']->name }}</a></td>
                <td>{{ $row['crop']->plot->name }}</td>
                <td>{{ $row['crop']->season }}</td>
                <td class="text-end">&#2547;{{ number_format($row['income'], 2) }}</td>
                <td class="text-end">&#2547;{{ number_format($row['expenses'], 2) }}</td>
                <td class="text-end fw-semibold {{ $row['profit'] < 0 ? 'text-danger' : '' }}">&#2547;{{ number_format($row['profit'], 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@else
<div class="card"><div class="card-body text-center text-muted py-5">No crops to report on yet.</div></div>
@endif
@endsection
