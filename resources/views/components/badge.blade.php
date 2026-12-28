@props([
    'variant' => 'primary',
    'tabular' => false,
])

@php
    $classes = match ($variant) {
        'accent' => 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-accent-soft text-on-accent-soft font-label text-label-md',
        'success' => 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-soft text-on-success-soft font-label text-label-md',
        'warning' => 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-soft text-on-warning-soft font-label text-label-md',
        'dot' => 'inline-block w-2.5 h-2.5 rounded-full bg-accent shrink-0',
        default => 'inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-md',
    };

    if ($tabular) {
        $classes .= ' tabular-nums';
    }
@endphp

@if ($variant === 'dot')
    <span role="status" {{ $attributes->merge(['class' => $classes]) }}></span>
@else
    <span role="status" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</span>
@endif
