@extends('layouts.app')
@section('title', 'Edit crop')

@section('content')
<h1 class="h3 mb-3">Edit crop</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('crops.update', $crop) }}" data-once>
            @csrf
            @method('PUT')
            @include('crops._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update crop</button>
                <a class="btn btn-outline-secondary" href="{{ route('crops.show', $crop) }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
