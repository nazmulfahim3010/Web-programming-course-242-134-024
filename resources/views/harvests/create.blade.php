@extends('layouts.app')
@section('title', 'Record harvest')

@section('content')
<h1 class="h3 mb-3">Record a harvest or sale</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('harvests.store') }}" data-once>
            @csrf
            @include('harvests._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-secondary" href="{{ route('harvests.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
