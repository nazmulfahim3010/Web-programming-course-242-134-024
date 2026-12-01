@extends('layouts.app')
@section('title', 'Edit expense')

@section('content')
<h1 class="h3 mb-3">Edit expense</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.update', $expense) }}" data-once>
            @csrf
            @method('PUT')
            @include('expenses._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Update expense</button>
                <a class="btn btn-outline-secondary" href="{{ route('expenses.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
