@extends('layouts.app')
@section('title', 'My plots')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My plots</h1>
    <a class="btn btn-amber" href="{{ route('plots.create') }}"><i class="bi bi-plus-lg"></i> Add plot</a>
</div>

@forelse ($plots as $plot)
    @if ($loop->first)
    <div class="table-responsive card"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Name</th><th>Area</th><th>Location</th><th>Soil</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
    @endif
            <tr>
                <td><a href="{{ route('plots.show', $plot) }}" class="fw-semibold text-decoration-none">{{ $plot->name }}</a></td>
                <td>{{ $plot->areaLabel() }}</td>
                <td>{{ $plot->location ?? '-' }}</td>
                <td>{{ $plot->soil_type ?? '-' }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('plots.edit', $plot) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('plots.destroy', $plot) }}" data-confirm="Delete this plot?">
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
        You have no plots yet. <a href="{{ route('plots.create') }}">Add your first plot</a>.
    </div></div>
@endforelse

<div class="mt-3">{{ $plots->links() }}</div>
@endsection
