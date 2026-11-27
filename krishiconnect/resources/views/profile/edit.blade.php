@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
@php($divisions = \App\Support\Locations::DIVISIONS)
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Profile</h4>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" data-once>
                    @csrf @method('PUT')
                    <div class="d-flex align-items-center mb-3 gap-3">
                        @if($user->profile_photo)
                            <img src="{{ asset('storage/'.$user->profile_photo) }}" class="rounded-circle" width="72" height="72" style="object-fit:cover" alt="Profile photo">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-success" style="width:72px;height:72px;font-size:2rem"><i class="bi bi-person"></i></div>
                        @endif
                        <div class="flex-grow-1">
                            <label for="profile_photo" class="form-label small">Profile photo (JPG/PNG, max 2 MB)</label>
                            <input type="file" id="profile_photo" name="profile_photo" accept=".jpg,.jpeg,.png" class="form-control form-control-sm @error('profile_photo') is-invalid @enderror">
                            @error('profile_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Name</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="division">Division</label>
                            <select id="division" name="division" class="form-select @error('division') is-invalid @enderror" data-district-target="#district">
                                <option value="">Select division</option>
                                @foreach(array_keys($divisions) as $d)
                                    <option value="{{ $d }}" @selected(old('division', $user->division) === $d)>{{ $d }}</option>
                                @endforeach
                            </select>
                            @error('division')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="district">District</label>
                            <select id="district" name="district" class="form-select @error('district') is-invalid @enderror" data-selected="{{ old('district', $user->district) }}">
                                <option value="">Select district</option>
                            </select>
                            @error('district')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="address">Address</label>
                            <input id="address" name="address" value="{{ old('address', $user->address) }}" class="form-control @error('address') is-invalid @enderror">
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @if($user->isBuyer())
                        <div class="col-12">
                            <label class="form-label" for="business_name">Business name (optional)</label>
                            <input id="business_name" name="business_name" value="{{ old('business_name', $user->business_name) }}" class="form-control @error('business_name') is-invalid @enderror">
                            @error('business_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        @endif
                        <div class="col-12">
                            <label class="form-label" for="bio">{{ $user->isFarmer() ? 'About your farm' : 'About' }}</label>
                            <textarea id="bio" name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="text-muted small mt-3">Email: {{ $user->email }} &middot; Role: {{ ucfirst($user->role) }}</div>
                    <button class="btn btn-primary mt-3" type="submit">Save changes</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h4 class="mb-3">Change password</h4>
                <form method="POST" action="{{ route('profile.password') }}" data-once>
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Current password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password">New password</label>
                        <input type="password" id="new_password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Confirm new password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-outline-primary" type="submit">Update password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>window.KC_DIVISIONS = @json($divisions);</script>
@endpush
