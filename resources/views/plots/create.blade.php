@extends('layouts.app')
@section('title', 'Add plot')

@section('content')
<h1 class="h3 mb-3">Add a plot</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('plots.store') }}" data-once>
            @csrf
            @include('plots._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save plot</button>
                <a class="btn btn-outline-secondary" href="{{ route('plots.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
