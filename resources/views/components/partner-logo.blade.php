@props([
    'partner',
    'size' => 'md',
])

@php
    $sizeClasses = $size === 'sm' ? 'w-12 h-12' : 'w-14 h-14';
    $initials = collect(explode(' ', trim($partner->name)))
        ->filter(fn ($word) => ! in_array(mb_strtolower($word), ['pt', 'cv', 'tbk', 'dan', 'di']))
        ->take(2)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');
@endphp

@if ($partner->logo_path)
    <img
        src="{{ str_starts_with($partner->logo_path, 'http') ? $partner->logo_path : asset($partner->logo_path) }}"
        alt="Logo {{ $partner->name }}"
        class="{{ $sizeClasses }} rounded-md object-contain shrink-0 border border-light-outline-variant bg-light-surface"
    >
@else
    <div class="{{ $sizeClasses }} rounded-md bg-light-primary text-light-on-primary font-headline text-title-md flex items-center justify-center shrink-0">
        {{ $initials ?: 'MI' }}
    </div>
@endif
