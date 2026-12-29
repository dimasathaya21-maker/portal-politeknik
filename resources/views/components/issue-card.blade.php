@props([
    'issue',
    'journal' => null,
    'showJournal' => false,
])

@php
    $resolvedJournal = $journal ?? $issue->journal;
    $issueUrl = route('journals.issues.show', [$resolvedJournal->slug, $issue]);
@endphp

<article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
            <span class="font-mono text-mono-md text-light-secondary tabular-nums">
                Vol. {{ $issue->volume }} No. {{ $issue->number }} ({{ $issue->year }})
            </span>
            @if ($showJournal && $resolvedJournal)
                <x-badge variant="primary" class="max-w-full truncate">
                    {{ $resolvedJournal->name }}
                </x-badge>
            @endif
        </div>

        <h3 class="font-headline text-title-lg text-light-primary text-balance">
            <a href="{{ $issueUrl }}" class="hover:text-light-secondary transition-colors duration-state-change">
                {{ $issue->title }}
            </a>
        </h3>

        @if ($issue->published_at)
            <p class="inline-flex items-center gap-1.5 font-body text-body-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_today</span>
                <span>Terbit {{ $issue->published_at->translatedFormat('d F Y') }}</span>
            </p>
        @endif
    </div>

    <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
        <a
            href="{{ $issueUrl }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors duration-state-change"
        >
            <span>Detail Edisi</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
        </a>

        @if ($issue->file_url)
            <a
                href="{{ $issue->file_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:underline"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                <span>Berkas PDF</span>
            </a>
        @endif
    </div>
</article>
