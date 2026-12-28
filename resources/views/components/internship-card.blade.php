@props([
    'internship',
    'showDaysRemaining' => true,
])

@php
    $isClosingSoon = $internship->is_closing_soon;
    $daysRemaining = $internship->days_remaining;
@endphp

<article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
    <header class="flex flex-col gap-gutter-xs">
        <div class="flex items-center justify-between gap-gutter-sm">
            <x-badge :variant="$isClosingSoon ? 'accent' : 'primary'" :tabular="true">
                {{ $internship->quota }} Kuota
            </x-badge>
            <span class="font-body text-body-sm text-light-on-surface-variant text-right truncate">{{ $internship->location }}</span>
        </div>
        <h3 class="font-headline text-title-lg text-light-primary mt-1">
            <a href="{{ route('internships.show', $internship->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">
                {{ $internship->title }}
            </a>
        </h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $internship->partner->name }}</p>
    </header>

    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
            Batas daftar: {{ $internship->deadline->translatedFormat('d F Y') }}
        </p>
        @if ($showDaysRemaining)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm tabular-nums whitespace-nowrap {{ $isClosingSoon ? 'bg-warning-soft text-on-warning-soft' : 'bg-accent-soft text-on-accent-soft' }}">
                {{ $daysRemaining === 0 ? 'Hari terakhir' : "Sisa {$daysRemaining} hari" }}
            </span>
        @endif
    </div>

    <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-md text-light-secondary">
            {{ $isClosingSoon ? 'Batas Segera' : 'Pendaftaran Dibuka' }}
        </span>
        <a href="{{ route('internships.show', $internship->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change shrink-0">
            <span>Lihat Detail</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
