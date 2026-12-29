@props([
    'journal',
])

@php
    $coverUrl = $journal->cover_image
        ? (str_starts_with($journal->cover_image, 'http') ? $journal->cover_image : asset($journal->cover_image))
        : null;
@endphp

<article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
    <div class="flex flex-col gap-gutter-md">
        <a href="{{ route('journals.show', $journal->slug) }}" class="block overflow-hidden rounded border border-light-outline-variant bg-light-primary-container">
            @if ($coverUrl)
                <img
                    src="{{ $coverUrl }}"
                    alt="Sampul {{ $journal->name }}"
                    class="w-full h-44 object-cover"
                >
            @else
                <div class="w-full h-44 flex flex-col items-center justify-center gap-gutter-xs text-light-primary bg-light-primary-container px-4 text-center">
                    <span class="material-symbols-outlined text-[40px]" aria-hidden="true">menu_book</span>
                    <span class="font-mono text-mono-md text-light-on-primary-container tabular-nums">
                        {{ $journal->issn ? 'ISSN '.$journal->issn : 'Jurnal Ilmiah' }}
                    </span>
                </div>
            @endif
        </a>

        <div class="flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center gap-gutter-xs">
                @if ($journal->issn)
                    <x-badge variant="primary" :tabular="true" class="font-mono text-[11px]">
                        ISSN {{ $journal->issn }}
                    </x-badge>
                @endif
                @if (isset($journal->issues_count))
                    <x-badge variant="accent" :tabular="true">
                        {{ $journal->issues_count }} Edisi
                    </x-badge>
                @endif
            </div>

            <h3 class="font-headline text-title-lg text-light-primary mt-1">
                <a href="{{ route('journals.show', $journal->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">
                    {{ $journal->name }}
                </a>
            </h3>

            <p class="font-body text-body-md text-light-on-surface-variant line-clamp-3">
                {{ $journal->description }}
            </p>
        </div>
    </div>

    <div class="pt-gutter-sm border-t border-light-outline-variant">
        <a
            href="{{ route('journals.show', $journal->slug) }}"
            class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change"
        >
            <span>Lihat Jurnal</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
