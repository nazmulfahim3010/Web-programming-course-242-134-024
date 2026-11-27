@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Users</h3>
    <form method="GET" class="d-flex gap-2">
        <select name="role" class="form-select form-select-sm" aria-label="Role">
            <option value="">All roles</option>
            @foreach(['farmer','buyer','admin'] as $r)<option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <input type="search" name="q" value="{{ $term }}" class="form-control form-control-sm" placeholder="Name, email or phone">
        <button class="btn btn-sm btn-primary" type="submit">Search</button>
    </form>
</div>
<div class="table-responsive">
    <table class="table table-kc table-hover align-middle bg-white">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>District</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone }}</td>
                <td><span class="badge bg-light text-dark border text-capitalize">{{ $u->role }}</span></td>
                <td>{{ $u->district ?: '—' }}</td>
                <td>@if($u->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Deactivated</span>@endif</td>
                <td class="text-end">
                    @if($u->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" data-confirm="{{ $u->is_active ? 'Deactivate' : 'Activate' }} {{ $u->name }}?">@csrf @method('PATCH')
                        <button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                    </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
