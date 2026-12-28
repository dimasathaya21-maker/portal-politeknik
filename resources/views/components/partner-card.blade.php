@props([
    'partner',
    'compact' => false,
    'badgeVariant' => 'primary',
])

@if ($compact)
    <div class="p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex items-center gap-gutter-md">
        <x-partner-logo :partner="$partner" size="md" />
        <div class="min-w-0">
            <p class="font-headline text-title-md text-light-primary truncate">{{ $partner->name }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant truncate">{{ $partner->sector }}</p>
        </div>
    </div>
@else
    <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
        <div class="flex flex-col gap-gutter-md">
            <div class="flex items-start gap-gutter-md">
                <x-partner-logo :partner="$partner" size="md" />
                <div class="flex flex-col gap-gutter-xs min-w-0">
                    <x-badge :variant="$badgeVariant" class="self-start">{{ $partner->sector }}</x-badge>
                    <h2 class="font-headline text-title-lg text-light-primary">{{ $partner->name }}</h2>
                </div>
            </div>
            @if ($partner->description)
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $partner->description }}</p>
            @endif
        </div>

        <footer class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
            @if ($partner->website)
                <a
                    href="{{ $partner->website }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change min-w-0"
                >
                    <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">language</span>
                    <span class="truncate">{{ $partner->website_display }}</span>
                </a>
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant shrink-0" aria-hidden="true">open_in_new</span>
            @else
                <span class="font-body text-body-sm text-light-on-surface-variant">Situs web belum tersedia</span>
            @endif
        </footer>
    </article>
@endif
