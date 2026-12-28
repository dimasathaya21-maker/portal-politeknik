@extends('layouts.public')

@section('title', 'Mitra Industri — '.($settings['site_name'] ?? 'Politeknik Nusantara'))

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        {{-- Page Header --}}
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs lg:gap-gutter-sm">
                    <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Jejaring Dunia Usaha & Industri</span>
                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Mitra Industri {{ $settings['site_name'] ?? 'Politeknik Nusantara' }}</h1>
                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-2xl">
                        Perusahaan dan institusi terkemuka yang berkolaborasi dalam penyelenggaraan magang bersertifikat, riset terapan, dan rekrutmen lulusan.
                    </p>
                </div>

                <div class="flex items-center gap-gutter-sm bg-light-primary-container px-gutter-md lg:px-gutter-lg py-gutter-md rounded-md self-start lg:self-auto shrink-0">
                    <span class="material-symbols-outlined text-[24px] text-light-primary" aria-hidden="true">handshake</span>
                    <div>
                        <p class="font-headline text-title-lg text-light-primary tabular-nums">{{ $partners->count() }} Mitra</p>
                        <p class="font-body text-body-sm text-light-on-primary-container">Aktif Bekerja Sama</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Partner Grid --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-lg lg:py-section">
            @if ($partners->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($partners as $partner)
                        <x-partner-card
                            :partner="$partner"
                            :badge-variant="$loop->even ? 'accent' : 'primary'"
                        />
                    @endforeach
                </div>
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">handshake</span>
                    <h2 class="font-headline text-title-lg text-light-primary">Belum ada data mitra industri</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Data mitra industri aktif akan ditampilkan di halaman ini.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
