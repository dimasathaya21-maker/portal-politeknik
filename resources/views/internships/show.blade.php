@extends('layouts.public')

@section('title', $internship->title.' — '.($settings['site_name'] ?? 'Politeknik Nusantara'))

@section('content')
    @php
        $descriptionParagraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r\n\r\n|\n\n/', (string) $internship->description) ?: [])
        ));
        $requirements = $internship->requirements_list;
        $daysRemaining = $internship->days_remaining;
    @endphp

    <div class="bg-light-surface-container-low py-gutter-lg lg:py-section-sm min-h-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
            {{-- Back Link --}}
            <div>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Lowongan Magang</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                {{-- Main Detail Content --}}
                <article class="lg:col-span-8 flex flex-col gap-gutter-lg p-gutter-md sm:p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <header class="flex flex-col gap-gutter-sm pb-gutter-md lg:pb-gutter-lg border-b border-light-outline-variant">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <x-badge variant="success" class="px-3 py-1">
                                {{ $internship->is_closing_soon ? 'Batas Segera' : 'Pendaftaran Dibuka' }}
                            </x-badge>
                            <span class="font-body text-body-sm text-light-on-surface-variant">{{ $internship->location }}</span>
                        </div>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">{{ $internship->title }}</h1>
                        <div class="flex items-center gap-gutter-sm pt-1">
                            <x-partner-logo :partner="$internship->partner" size="sm" />
                            <div>
                                <p class="font-headline text-title-md lg:text-title-lg text-light-on-surface-variant">{{ $internship->partner->name }}</p>
                                <p class="font-body text-body-sm text-light-on-surface-variant">{{ $internship->partner->sector }}</p>
                            </div>
                        </div>
                    </header>

                    <section class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-title-lg lg:text-headline-sm text-light-primary">Deskripsi Pekerjaan</h2>
                        @foreach ($descriptionParagraphs as $index => $paragraph)
                            <p class="font-body {{ $index === 0 ? 'text-body-md lg:text-body-lg' : 'text-body-md' }} text-light-on-surface-variant text-pretty max-w-prose">
                                {{ $paragraph }}
                            </p>
                        @endforeach
                    </section>

                    @if (count($requirements) > 0)
                        <section class="flex flex-col gap-gutter-sm">
                            <h2 class="font-headline text-title-lg lg:text-headline-sm text-light-primary">Syarat Pendaftaran</h2>
                            <ul class="flex flex-col gap-gutter-sm">
                                @foreach ($requirements as $req)
                                    <li class="flex items-start gap-gutter-sm">
                                        <span class="material-symbols-outlined text-[20px] text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                                        <span class="font-body text-body-md text-light-on-surface">{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </article>

                {{-- Action Sidebar --}}
                <aside class="lg:col-span-4 flex flex-col gap-gutter-lg p-gutter-md sm:p-gutter-lg rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <h2 class="font-headline text-title-lg text-light-primary">Ringkasan Pendaftaran</h2>

                    <div class="flex flex-col">
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm border-b border-light-outline-variant">
                            <span class="font-body text-body-md text-light-on-surface-variant">Kuota Tersedia</span>
                            <span class="font-headline text-title-md text-light-primary tabular-nums">{{ $internship->quota }} Mahasiswa</span>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm border-b border-light-outline-variant">
                            <span class="font-body text-body-md text-light-on-surface-variant">Batas Daftar</span>
                            <span class="font-headline text-title-md text-light-secondary tabular-nums text-right">{{ $internship->deadline->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm border-b border-light-outline-variant">
                            <span class="font-body text-body-md text-light-on-surface-variant">Sisa Waktu</span>
                            <span class="font-headline text-title-md text-light-primary tabular-nums">
                                {{ $daysRemaining === 0 ? 'Hari terakhir' : "{$daysRemaining} Hari" }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <span class="font-body text-body-md text-light-on-surface-variant">Lokasi</span>
                            <span class="font-headline text-title-md text-light-primary text-right">{{ $internship->location }}</span>
                        </div>
                    </div>

                    @if ($internship->apply_url)
                        <x-button
                            :href="$internship->apply_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            variant="accent"
                            class="w-full py-3"
                        >
                            <span>Daftar Magang</span>
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                        </x-button>
                        <p class="font-body text-body-sm text-light-on-surface-variant text-center">
                            Anda akan diarahkan ke tautan pendaftaran resmi milik {{ $internship->partner->name }}.
                        </p>
                    @else
                        <div class="p-gutter-md rounded bg-light-surface-container-low text-light-on-surface-variant font-body text-body-sm">
                            Tautan pendaftaran daring belum tersedia. Silakan hubungi unit kerja sama industri kampus.
                        </div>
                    @endif

                    @if ($internship->partner->website)
                        <div class="pt-gutter-md border-t border-light-outline-variant">
                            <p class="font-label text-label-md text-light-on-surface-variant mb-1">Profil Mitra</p>
                            <a
                                href="{{ $internship->partner->website }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary break-all"
                            >
                                <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">language</span>
                                <span>{{ $internship->partner->website_display }}</span>
                            </a>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
@endsection
