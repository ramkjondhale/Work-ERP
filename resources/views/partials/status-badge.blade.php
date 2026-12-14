@php
    $colors = [
        'Created' => 'secondary',
        'In Progress' => 'primary',
        'Completed' => 'success',
        'Failed' => 'danger',
        'Approved' => 'success',
        'Rejected' => 'danger',
    ];
@endphp

<span class="badge text-bg-{{ $colors[$status] ?? 'dark' }}">{{ $status }}</span>
