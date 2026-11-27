@extends('layouts.app')
@section('title', 'Listing moderation')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Listing moderation</h3>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" aria-label="Status">
            <option value="">All statuses</option>
            @foreach(['active','sold_out','inactive','suspended'] as $s)<option value="{{ $s }}" @selected($status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach
        </select>
        <input type="search" name="q" value="{{ $term }}" class="form-control form-control-sm" placeholder="Title">
        <button class="btn btn-sm btn-primary" type="submit">Filter</button>
    </form>
</div>
<div class="table-responsive">
    <table class="table table-kc table-hover align-middle bg-white">
        <thead><tr><th>Title</th><th>Farmer</th><th>Category</th><th>Reports</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @foreach($listings as $l)
            <tr>
                <td><a class="text-decoration-none" href="{{ route('listings.show', $l) }}">{{ $l->title }}</a></td>
                <td>{{ $l->farmer->name }}</td><td>{{ $l->category->name }}</td>
                <td>{{ $l->reports_count }}</td>
                <td><x-status-badge :status="$l->status" /></td>
                <td class="text-end">
                    @if($l->status === 'suspended')
                        <form method="POST" action="{{ route('admin.listings.restore', $l) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success" type="submit">Restore</button></form>
                    @else
                        <form method="POST" action="{{ route('admin.listings.suspend', $l) }}" data-confirm="Suspend this listing?">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger" type="submit">Suspend</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $listings->links() }}
@endsection
