@props([
    'article',
    'featured' => false,
    'badgeVariant' => 'primary',
])

@if ($featured)
    <article class="md:col-span-2 grid grid-cols-1 md:grid-cols-12 gap-gutter-md lg:gap-gutter-lg p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
        @if ($article->image_path)
            <div class="md:col-span-5">
                <a href="{{ route('news.show', $article->slug) }}" class="block overflow-hidden rounded">
                    <img
                        src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}"
                        alt="{{ $article->title }}"
                        class="w-full h-48 md:h-56 object-cover"
                    >
                </a>
            </div>
        @endif
        <div class="{{ $article->image_path ? 'md:col-span-7' : 'md:col-span-12' }} flex flex-col justify-between gap-gutter-sm">
            <div class="flex flex-col gap-gutter-sm">
                @if ($article->category)
                    <x-badge variant="primary" class="self-start">{{ $article->category }}</x-badge>
                @endif
                <h3 class="font-headline text-title-lg md:text-headline-sm text-light-primary text-balance">
                    <a href="{{ route('news.show', $article->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">
                        {{ $article->title }}
                    </a>
                </h3>
                @if ($article->excerpt)
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $article->excerpt }}</p>
                @endif
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs">
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    {{ $article->published_at?->translatedFormat('d F Y') }}@if ($article->author) · {{ $article->author }}@endif
                </p>
                <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary">
                    <span>Baca Berita</span>
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </article>
@else
    <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
        <header class="flex flex-col gap-gutter-xs">
            @if ($article->category)
                <x-badge :variant="$badgeVariant" class="self-start">{{ $article->category }}</x-badge>
            @endif
            <h3 class="font-headline text-title-lg text-light-primary mt-1">
                <a href="{{ route('news.show', $article->slug) }}" class="hover:text-light-secondary transition-colors duration-state-change">
                    {{ $article->title }}
                </a>
            </h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $article->published_at?->translatedFormat('d F Y') }}</p>
        </header>
        @if ($article->excerpt)
            <p class="font-body text-body-md text-light-on-surface-variant">{{ $article->excerpt }}</p>
        @endif
        <footer class="pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('news.show', $article->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary">
                <span>Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </a>
        </footer>
    </article>
@endif
