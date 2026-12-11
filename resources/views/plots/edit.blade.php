@extends('layouts.app')
@section('title', 'Edit plot')

@section('content')
<h1 class="h3 mb-3">Edit plot</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('plots.update', $plot) }}" data-once>
            @csrf
            @method('PUT')
            @include('plots._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update plot</button>
                <a class="btn btn-outline-secondary" href="{{ route('plots.show', $plot) }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
