@extends('layouts.app')
@section('title', 'Edit product')
@section('content')
<h3 class="mb-3">Edit product</h3>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
    <form method="POST" action="{{ route('farmer.listings.update', $listing) }}" enctype="multipart/form-data" data-once>
        @method('PUT')
        @include('farmer.listings._form')
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary" type="submit">Save changes</button>
            <a class="btn btn-outline-secondary" href="{{ route('farmer.listings.index') }}">Cancel</a>
        </div>
    </form>
</div></div>
@endsection
