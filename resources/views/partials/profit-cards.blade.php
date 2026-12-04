{{-- expects $profit = ['income' => , 'expenses' => , 'profit' => ] --}}
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
        <div class="text-muted small">Income</div>
        <div class="stat-value">&#2547;{{ number_format($profit['income'], 2) }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
        <div class="text-muted small">Expenses</div>
        <div class="stat-value text-danger">&#2547;{{ number_format($profit['expenses'], 2) }}</div>
    </div></div></div>
    <div class="col-md-4"><div class="card stat-card h-100"><div class="card-body">
        <div class="text-muted small">{{ $profit['profit'] >= 0 ? 'Profit' : 'Loss' }}</div>
        <div class="stat-value {{ $profit['profit'] >= 0 ? '' : 'text-danger' }}">&#2547;{{ number_format($profit['profit'], 2) }}</div>
    </div></div></div>
</div>
