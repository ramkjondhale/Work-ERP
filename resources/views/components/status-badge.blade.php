@props(['status'])

@php
    $class = match ($status) {
        'Completed' => 'bg-success',
        'In Progress' => 'bg-primary',
        'Rejected' => 'bg-danger',
        default => 'bg-warning text-dark',
    };
@endphp

<span class="badge {{ $class }}">
    {{ $status }}
</span>
