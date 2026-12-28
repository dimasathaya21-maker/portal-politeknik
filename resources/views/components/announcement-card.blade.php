@props(['announcement'])

<a
    href="{{ route('announcements.show', $announcement->slug) }}"
    class="flex flex-col gap-gutter-xs p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change"
>
    <div class="flex items-center gap-gutter-sm">
        @if ($announcement->is_important)
            <x-badge variant="dot" aria-label="Pengumuman penting" />
            <span class="font-label text-label-md text-light-secondary">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
        @else
            <span class="font-label text-label-md text-light-on-surface-variant">{{ $announcement->published_at?->translatedFormat('d F Y') }}</span>
        @endif
    </div>
    <h3 class="font-headline text-title-md text-light-primary">{{ $announcement->title }}</h3>
    @if ($announcement->summary)
        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $announcement->summary }}</p>
    @endif
</a>
