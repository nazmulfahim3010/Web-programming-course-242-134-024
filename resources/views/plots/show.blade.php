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
<div class="card">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Area</dt><dd class="col-sm-9">{{ $plot->areaLabel() }}</dd>
            <dt class="col-sm-3">Location</dt><dd class="col-sm-9">{{ $plot->location ?? '-' }}</dd>
            <dt class="col-sm-3">Soil type</dt><dd class="col-sm-9">{{ $plot->soil_type ?? '-' }}</dd>
            <dt class="col-sm-3">Notes</dt><dd class="col-sm-9">{{ $plot->notes ?? '-' }}</dd>
        </dl>
    </div>
</div>
@endsection
