@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer';

    $variantClasses = match ($variant) {
        'accent' => 'bg-light-secondary text-light-on-secondary hover:opacity-90 focus-visible:outline-light-secondary active:opacity-80',
        'outline' => 'border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low focus-visible:outline-light-primary',
        default => 'bg-light-primary text-light-on-primary hover:bg-light-inverse-surface focus-visible:outline-light-primary active:opacity-90',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $variantClasses"]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base $variantClasses"]) }}>
        {{ $slot }}
    </button>
@endif
