@extends('layouts.app')
@section('title', 'Forgot password')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="mb-3 text-center">Forgot password</h3>
                <p class="text-muted small">Enter your email and we will send you a link to reset your password.</p>
                <form method="POST" action="{{ route('password.email') }}" data-once>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Send reset link</button>
                </form>
                <p class="text-center small mt-3 mb-0"><a href="{{ route('login') }}">Back to login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
