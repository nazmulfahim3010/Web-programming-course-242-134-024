@extends('layouts.app')
@section('title', 'Add expense')

@section('content')
<h1 class="h3 mb-3">Record an expense</h1>
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('expenses.store') }}" data-once>
            @csrf
            @include('expenses._form')
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save expense</button>
                <a class="btn btn-outline-secondary" href="{{ route('expenses.index') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
