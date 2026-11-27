@props(['status'])
@php
    $class = match ($status) {
        'pending' => 'warning text-dark',
        'accepted', 'active', 'action_taken' => 'success',
        'rejected', 'suspended' => 'danger',
        'completed' => 'primary',
        'open' => 'warning text-dark',
        default => 'secondary',
    };
@endphp
<span class="badge bg-{{ $class }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
