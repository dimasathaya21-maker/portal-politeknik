@extends('layouts.public')

@section('title', 'Beranda — '.($settings['site_name'] ?? 'Politeknik Nusantara'))

@section('content')
    @php
        $missionItems = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($settings['mission'] ?? '')) ?: [])
        ));
        $greetingParagraphs = array_values(array_filter(
            array_map('trim', preg_split('/\r\n\r\n|\n\n/', (string) ($settings['director_greeting_body'] ?? '')) ?: [])
        ));
        $heroImage = $settings['hero_image'] ?? 'images/hero_kampus.jpg';
        $directorPhoto = $settings['director_photo'] ?? 'images/direktur_portrait.jpg';
        $facilityImage = $settings['facility_section_image'] ?? 'images/fasilitas_lab.jpg';
        $heroImageUrl = str_starts_with($heroImage, 'http') ? $heroImage : asset($heroImage);
        $directorPhotoUrl = str_starts_with($directorPhoto, 'http') ? $directorPhoto : asset($directorPhoto);
        $facilityImageUrl = str_starts_with($facilityImage, 'http') ? $facilityImage : asset($facilityImage);
    @endphp

    {{-- Hero --}}
    <section class="bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-xl lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                @if (! empty($settings['hero_badge']))
                    <x-badge variant="accent" class="self-start px-3 py-1">
                        {{ $settings['hero_badge'] }}
                    </x-badge>
                @endif

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    {{ $settings['hero_title'] ?? 'Mencetak Talenta Vokasi Siap Industri & Berdaya Saing Global' }}
                </h1>

                <p class="font-body text-body-md lg:text-body-lg text-light-primary-container text-pretty max-w-prose">
                    {{ $settings['hero_subtitle'] ?? 'Politeknik Nusantara menghubungkan kurikulum terapan berbasis praktik langsung dengan mitra industri nasional dan multinasional.' }}
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-sm sm:gap-gutter-md">
                    <x-button :href="route('internships.index')" variant="accent" class="px-6 py-3">
                        <span>Jelajahi Lowongan Magang</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </x-button>
                    <x-button href="#program-studi" variant="outline" class="px-6 py-3 hover:bg-light-primary-container">
                        <span>Lihat Program Studi</span>
                    </x-button>
                </div>

                <div class="grid grid-cols-3 gap-gutter-md lg:gap-gutter-lg pt-gutter-md border-t border-light-outline">
                    <div>
                        <p class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary tabular-nums">{{ $settings['hero_stat_partners'] ?? $activePartnerCount }}</p>
                        <p class="font-body text-body-sm text-light-primary-container">Mitra Industri Aktif</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary tabular-nums">{{ $settings['hero_stat_absorption'] ?? '94%' }}</p>
                        <p class="font-body text-body-sm text-light-primary-container">Serapan Lulusan 6 Bulan</p>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary tabular-nums">{{ $settings['hero_stat_programs'] ?? $studyPrograms->count() }}</p>
                        <p class="font-body text-body-sm text-light-primary-container">Program Studi Terapan</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <img
                    src="{{ $heroImageUrl }}"
                    alt="Gedung utama kampus {{ $settings['site_name'] ?? 'Politeknik Nusantara' }} yang modern"
                    class="w-full h-56 sm:h-80 lg:h-[420px] object-cover rounded-lg border border-light-outline"
                >
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    <section class="bg-light-surface py-section-sm lg:py-section border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="hidden lg:block lg:col-span-4">
                <img
                    src="{{ $directorPhotoUrl }}"
                    alt="{{ $settings['director_name'] ?? 'Direktur' }}"
                    class="w-full h-[380px] object-cover rounded-lg border border-light-outline-variant"
                >
            </div>

            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Sambutan Direktur</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    {{ $settings['director_greeting_title'] ?? 'Sinergi Kampus dan Industri untuk Kemandirian Teknologi Bangsa' }}
                </h2>

                <div class="flex lg:hidden items-center gap-gutter-md">
                    <img
                        src="{{ $directorPhotoUrl }}"
                        alt="{{ $settings['director_name'] ?? 'Direktur' }}"
                        class="w-20 h-24 object-cover rounded border border-light-outline-variant shrink-0"
                    >
                    <div>
                        <p class="font-headline text-title-md text-light-primary">{{ $settings['director_name'] ?? 'Dr. Ir. Hendra Wijaya, M.T.' }}</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $settings['director_title'] ?? 'Direktur Politeknik Nusantara' }}</p>
                    </div>
                </div>

                @foreach ($greetingParagraphs as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-md lg:text-body-lg' : 'text-body-md' }} text-light-on-surface-variant text-pretty max-w-prose">
                        {{ $paragraph }}
                    </p>
                @endforeach

                <div class="hidden lg:block pt-gutter-sm">
                    <p class="font-headline text-title-lg text-light-primary">{{ $settings['director_name'] ?? 'Dr. Ir. Hendra Wijaya, M.T.' }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $settings['director_title'] ?? 'Direktur Politeknik Nusantara' }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="bg-light-surface-container-low py-section-sm lg:py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            {{-- Berita Terbaru --}}
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                    <div>
                        <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Kabar Kampus</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary">Berita Terbaru</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($latestNews->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md lg:gap-gutter-lg items-stretch">
                        @foreach ($latestNews as $article)
                            <x-news-card
                                :article="$article"
                                :featured="$loop->first"
                                :badge-variant="$loop->iteration === 2 ? 'accent' : 'primary'"
                            />
                        @endforeach
                    </div>
                @else
                    <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita terbaru saat ini.</p>
                    </div>
                @endif
            </div>

            {{-- Pengumuman --}}
            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex flex-wrap items-end justify-between gap-gutter-sm">
                    <div>
                        <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Informasi Resmi</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary">Pengumuman</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        <span>Lihat Semua</span>
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                @if ($latestAnnouncements->isNotEmpty())
                    <div class="flex flex-col gap-gutter-md">
                        @foreach ($latestAnnouncements as $announcement)
                            <x-announcement-card :announcement="$announcement" />
                        @endforeach
                    </div>
                @else
                    <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman aktif saat ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="bg-light-surface py-section-sm lg:py-section border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md p-gutter-lg lg:p-gutter-xl rounded-lg bg-light-primary text-light-on-primary">
                <span class="font-label text-label-md lg:text-label-lg text-accent-soft">Visi Institusi</span>
                <h2 class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary text-balance">
                    {{ $settings['vision'] ?? 'Menjadi Politeknik Unggulan Berstandar Internasional yang Inovatif dan Adaptif terhadap Industri pada Tahun 2035.' }}
                </h2>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md justify-center">
                <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Misi Strategis</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-primary">Komitmen Penyelenggaraan Pendidikan</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($missionItems as $mission)
                        <li class="flex items-start gap-gutter-sm p-gutter-md rounded-md bg-light-surface-container-low">
                            <span class="material-symbols-outlined text-[20px] text-light-secondary mt-0.5 shrink-0" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-light-on-surface">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section id="program-studi" class="bg-light-surface-container-low py-section-sm lg:py-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-sm lg:gap-gutter-md">
                <div>
                    <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Pendidikan Vokasi</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Program Studi Unggulan</h2>
                </div>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md lg:text-right">
                    Kurikulum 70% praktik laboratorium dan proyek industri bersama dosen praktisi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($studyPrograms as $program)
                    <article class="h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="w-11 h-11 rounded bg-light-primary-container text-light-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                            </div>
                            <span class="font-mono text-mono-md text-light-secondary">{{ $program->level }}</span>
                            <h3 class="font-headline text-title-lg text-light-primary">{{ $program->name }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                        </div>
                        @if ($program->accreditation)
                            <span class="font-label text-label-md text-light-primary">{{ $program->accreditation }}</span>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="bg-light-surface py-section-sm lg:py-section border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Infrastruktur Kampus</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance">
                    {{ $settings['facility_section_title'] ?? 'Fasilitas Laboratorium Berstandar Industri' }}
                </h2>
                <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                    {{ $settings['facility_section_subtitle'] ?? 'Setiap jurusan dilengkapi bengkel kerja dan laboratorium terapan yang dirancang menyerupai lingkungan kerja nyata di perusahaan mitra.' }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
                    @foreach ($facilities as $facility)
                        <div class="p-gutter-md rounded-md bg-light-surface-container-low">
                            <p class="font-headline text-title-md text-light-primary">{{ $facility->name }}</p>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <img
                    src="{{ $facilityImageUrl }}"
                    alt="Laboratorium otomasi dan robotika modern di {{ $settings['site_name'] ?? 'Politeknik Nusantara' }}"
                    class="w-full h-56 sm:h-80 lg:h-[380px] object-cover rounded-lg border border-light-outline-variant"
                >
            </div>
        </div>
    </section>

    {{-- Mitra Industri --}}
    <section class="bg-light-surface-container-low py-section-sm lg:py-section border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div>
                    <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Jejaring Kemitraan</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Mitra Industri</h2>
                </div>
                <x-button :href="route('partners.index')" variant="primary" class="self-start sm:self-auto">
                    <span>Lihat Semua Mitra</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </x-button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @foreach ($partners as $partner)
                    <x-partner-card :partner="$partner" :compact="true" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lowongan Magang Terbaru --}}
    <section class="bg-light-primary-container py-section-sm lg:py-section border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div>
                    <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Karier & Pemagangan</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Lowongan Magang Terbaru</h2>
                </div>
                <x-button :href="route('internships.index')" variant="accent" class="self-start sm:self-auto">
                    <span>Lihat Semua Lowongan</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </x-button>
            </div>

            @if ($latestInternships->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($latestInternships as $internship)
                        <x-internship-card :internship="$internship" :show-days-remaining="false" />
                    @endforeach
                </div>
            @else
                <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant">Saat ini belum ada lowongan magang yang dibuka.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
