@extends('layouts.app')
@section('title', 'Edit harvest')

@section('content')
<h1 class="h3 mb-3">Edit harvest</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('harvests.update', $harvest) }}" data-once>
            @csrf
            @method('PUT')
            @include('harvests._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update</button>
                <a class="btn btn-outline-secondary" href="{{ route('harvests.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
