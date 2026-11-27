@extends('layouts.app')
@section('title', 'Register')
@section('content')
@php
    $divisions = \App\Support\Locations::DIVISIONS;
@endphp
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="mb-3 text-center">Create your account</h3>
                <form method="POST" action="{{ route('register') }}" data-once novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label d-block">I am a</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="role" id="role-farmer" value="farmer" {{ old('role') === 'farmer' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="role-farmer"><i class="bi bi-tree"></i> Farmer (seller)</label>
                            <input type="radio" class="btn-check" name="role" id="role-buyer" value="buyer" {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }}>
                            <label class="btn btn-outline-primary" for="role-buyer"><i class="bi bi-shop"></i> Buyer</label>
                        </div>
                        @error('role')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full name</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone') }}" placeholder="01712345678" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="division" class="form-label">Division</label>
                            <select id="division" name="division" class="form-select @error('division') is-invalid @enderror" data-district-target="#district" required>
                                <option value="">Select division</option>
                                @foreach(array_keys($divisions) as $d)
                                    <option value="{{ $d }}" @selected(old('division') === $d)>{{ $d }}</option>
                                @endforeach
                            </select>
                            @error('division')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="district" class="form-label">District</label>
                            <select id="district" name="district" class="form-select @error('district') is-invalid @enderror" data-selected="{{ old('district') }}" required>
                                <option value="">Select district</option>
                            </select>
                            @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Confirm password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <button class="btn btn-primary w-100 mt-4" type="submit">Register</button>
                </form>
                <p class="text-center small mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>window.KC_DIVISIONS = @json($divisions);</script>
@endpush
