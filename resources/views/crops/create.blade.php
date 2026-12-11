@extends('layouts.app')
@section('title', 'Add crop')

@section('content')
<h1 class="h3 mb-3">Add a crop</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('crops.store') }}" data-once>
            @csrf
            @include('crops._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save crop</button>
                <a class="btn btn-outline-secondary" href="{{ route('crops.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
