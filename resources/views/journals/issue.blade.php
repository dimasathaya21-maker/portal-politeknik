@extends('layouts.public')

@section('title', $issue->title.' — '.$journal->name)

@section('content')
    <div class="bg-light-surface-container-low min-h-full py-gutter-lg lg:py-section-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('journals.show', $journal->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke {{ $journal->name }}</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                <article class="lg:col-span-8 flex flex-col gap-gutter-lg p-gutter-md sm:p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <header class="flex flex-col gap-gutter-sm pb-gutter-md border-b border-light-outline-variant">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <x-badge variant="accent" :tabular="true" class="font-mono px-3 py-1">
                                Vol. {{ $issue->volume }} No. {{ $issue->number }} ({{ $issue->year }})
                            </x-badge>
                            @if ($journal->issn)
                                <x-badge variant="primary" :tabular="true" class="font-mono px-3 py-1">
                                    ISSN {{ $journal->issn }}
                                </x-badge>
                            @endif
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                            {{ $issue->title }}
                        </h1>

                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            {{ $journal->name }}@if ($issue->published_at) · Terbit {{ $issue->published_at->translatedFormat('d F Y') }}@endif
                        </p>
                    </header>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Jurnal</dt>
                            <dd class="font-body text-body-md text-light-primary mt-1">{{ $journal->name }}</dd>
                        </div>
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                            <dt class="font-label text-label-md text-light-on-surface-variant">ISSN</dt>
                            <dd class="font-mono text-mono-md text-light-primary mt-1 tabular-nums">{{ $journal->issn ?: '—' }}</dd>
                        </div>
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Volume / Nomor</dt>
                            <dd class="font-mono text-mono-md text-light-primary mt-1 tabular-nums">Volume {{ $issue->volume }}, Nomor {{ $issue->number }}</dd>
                        </div>
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                            <dt class="font-label text-label-md text-light-on-surface-variant">Tahun & Tanggal Terbit</dt>
                            <dd class="font-body text-body-md text-light-primary mt-1 tabular-nums">
                                {{ $issue->published_at ? $issue->published_at->translatedFormat('d F Y') : $issue->year }}
                            </dd>
                        </div>
                    </dl>

                    <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center gap-gutter-sm">
                        @if ($issue->file_url)
                            <x-button
                                :href="$issue->file_url"
                                variant="accent"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="px-6 py-3"
                            >
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                                <span>Unduh / Buka Berkas Edisi</span>
                            </x-button>
                        @else
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                Berkas digital untuk edisi ini belum tersedia.
                            </p>
                        @endif

                        <x-button :href="route('journals.show', $journal->slug)" variant="outline" class="px-6 py-3">
                            <span>Lihat Semua Edisi</span>
                        </x-button>
                    </div>
                </article>

                <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-title-lg text-light-primary">Edisi Lainnya</h2>
                    @if ($otherIssues->isNotEmpty())
                        @foreach ($otherIssues as $other)
                            <a
                                href="{{ route('journals.issues.show', [$journal->slug, $other]) }}"
                                class="flex flex-col gap-gutter-xs p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change"
                            >
                                <span class="font-mono text-mono-md text-light-secondary tabular-nums">
                                    Vol. {{ $other->volume }} No. {{ $other->number }} ({{ $other->year }})
                                </span>
                                <h3 class="font-headline text-title-md text-light-primary">{{ $other->title }}</h3>
                                @if ($other->published_at)
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $other->published_at->translatedFormat('d F Y') }}</p>
                                @endif
                            </a>
                        @endforeach
                    @else
                        <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
                            <p class="font-body text-body-sm text-light-on-surface-variant">Tidak ada edisi lain pada jurnal ini.</p>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
@endsection
