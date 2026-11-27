@extends('layouts.app')
@section('title', 'Add product')
@section('content')
<h3 class="mb-3">Add a new product</h3>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
    <form method="POST" action="{{ route('farmer.listings.store') }}" enctype="multipart/form-data" data-once>
        @include('farmer.listings._form')
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Publish listing</button>
            <a class="btn btn-outline-secondary" href="{{ route('farmer.listings.index') }}">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
