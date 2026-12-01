@extends('layouts.app')
@section('title', 'My crops')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">My crops</h1>
    <a class="btn btn-amber" href="{{ route('crops.create') }}"><i class="bi bi-plus-lg"></i> Add crop</a>
</div>

@forelse ($crops as $crop)
    @if ($loop->first)
    <div class="table-responsive card"><table class="table table-hover align-middle mb-0">
        <thead><tr><th>Crop</th><th>Plot</th><th>Season</th><th>Planted</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
    @endif
            <tr>
                <td><a href="{{ route('crops.show', $crop) }}" class="fw-semibold text-decoration-none">{{ $crop->name }}</a>
                    @if($crop->variety)<span class="text-muted small">({{ $crop->variety }})</span>@endif</td>
                <td>{{ $crop->plot->name }}</td>
                <td>{{ $crop->season }}</td>
                <td>{{ $crop->planted_on->format('d M Y') }}</td>
                <td><span class="badge {{ $crop->badgeClass() }}">{{ \App\Models\Crop::STATUSES[$crop->status] }}</span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('crops.edit', $crop) }}">Edit</a>
                    <form class="d-inline" method="POST" action="{{ route('crops.destroy', $crop) }}" data-confirm="Delete this crop?">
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
        No crops yet. <a href="{{ route('crops.create') }}">Add your first crop</a>.
    </div></div>
@endforelse

<div class="mt-3">{{ $crops->links() }}</div>
@endsection
