@props(['status'])

@php
    $colors = [
        'Completed' => 'success',
        'In Progress' => 'primary',
        'Pending' => 'warning',
        'Rejected' => 'danger',
    ];

    $color = $colors[$status] ?? 'secondary';
@endphp

<span class="badge bg-{{ $color }}">
    {{ $status }}
</span>
