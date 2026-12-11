@extends('layouts.app')
@section('title', 'Expenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Expenses</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('export.expenses', array_filter($filters ?? [])) }}"><i class="bi bi-download"></i> CSV</a>
        <a class="btn btn-amber" href="{{ route('expenses.create') }}"><i class="bi bi-plus-lg"></i> Record expense</a>
    </div>
</div>

<form method="GET" action="{{ route('expenses.index') }}" class="card card-body mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label for="f_plot" class="form-label small mb-1">Plot</label>
            <select id="f_plot" name="plot_id" class="form-select form-select-sm">
                <option value="">All plots</option>
                @foreach ($plots as $plot)
                    <option value="{{ $plot->id }}" @selected((int) ($filters['plot_id'] ?? 0) === $plot->id)>{{ $plot->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="f_cat" class="form-label small mb-1">Category</label>
            <select id="f_cat" name="category" class="form-select form-select-sm">
                <option value="">All categories</option>
                @foreach (\App\Models\Expense::CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 col-6">
            <label for="f_from" class="form-label small mb-1">From</label>
            <input type="date" id="f_from" name="from" value="{{ $filters['from'] ?? '' }}" class="form-control form-control-sm @error('from') is-invalid @enderror">
        </div>
        <div class="col-md-2 col-6">
            <label for="f_to" class="form-label small mb-1">To</label>
            <input type="date" id="f_to" name="to" value="{{ $filters['to'] ?? '' }}" class="form-control form-control-sm @error('to') is-invalid @enderror">
            @error('to')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-sm btn-primary flex-grow-1" type="submit">Filter</button>
            <a class="btn btn-sm btn-outline-secondary" href="{{ route('expenses.index') }}">Reset</a>
        </div>
    </div>
</form>

<div class="card stat-card mb-3"><div class="card-body">
    <div class="text-muted small">{{ array_filter($filters ?? []) ? 'Total (filtered)' : 'Total spent' }}</div>
    <div class="stat-value">&#2547;{{ number_format($total, 2) }}</div>
</div></div>

@forelse ($expenses as $expense)
    @if ($loop->first)
    <div class="table-responsive card"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Date</th><th>Category</th><th>Plot / crop</th><th>Description</th><th class="text-end">Amount</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
    @endif
            <tr>
                <td>{{ $expense->spent_on->format('d M Y') }}</td>
                <td><span class="badge bg-secondary">{{ $expense->categoryLabel() }}</span></td>
                <td>{{ $expense->plot->name }}@if($expense->crop) <span class="text-muted small">/ {{ $expense->crop->name }}</span>@endif</td>
                <td>{{ $expense->description ?? '-' }}</td>
                <td class="text-end">&#2547;{{ number_format($expense->amount, 2) }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('expenses.edit', $expense) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('expenses.destroy', $expense) }}" data-confirm="Delete this expense?">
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
        No expenses recorded yet. <a href="{{ route('expenses.create') }}">Record your first expense</a>.
    </div></div>
@endforelse

<div class="mt-3">{{ $expenses->links() }}</div>
@endsection
