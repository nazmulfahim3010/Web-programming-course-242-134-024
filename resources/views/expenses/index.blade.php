@extends('layouts.app')
@section('title', 'Expenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Expenses</h1>
    <a class="btn btn-amber" href="{{ route('expenses.create') }}"><i class="bi bi-plus-lg"></i> Record expense</a>
</div>

<div class="card stat-card mb-3"><div class="card-body">
    <div class="text-muted small">Total spent</div>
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
