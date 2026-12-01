@extends('layouts.app')
@section('title', $crop->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $crop->name }} <span class="badge {{ $crop->badgeClass() }} fs-6">{{ \App\Models\Crop::STATUSES[$crop->status] }}</span></h1>
    <div>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('crops.edit', $crop) }}">Edit</a>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('crops.index') }}">Back</a>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Plot</dt><dd class="col-sm-9"><a href="{{ route('plots.show', $crop->plot) }}">{{ $crop->plot->name }}</a></dd>
            <dt class="col-sm-3">Variety</dt><dd class="col-sm-9">{{ $crop->variety ?? '-' }}</dd>
            <dt class="col-sm-3">Season</dt><dd class="col-sm-9">{{ $crop->season }}</dd>
            <dt class="col-sm-3">Planted on</dt><dd class="col-sm-9">{{ $crop->planted_on->format('d M Y') }}</dd>
            <dt class="col-sm-3">Expected harvest</dt><dd class="col-sm-9">{{ $crop->expected_harvest_on?->format('d M Y') ?? '-' }}</dd>
            <dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $crop->notes ?? '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
