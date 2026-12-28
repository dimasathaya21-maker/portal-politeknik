@extends('layouts.public')

@section('title', 'Lowongan Magang — '.($settings['site_name'] ?? 'Politeknik Nusantara'))

@section('content')
    <div class="bg-light-surface-container-low min-h-full">
        {{-- Page Header + Search & Filter Bar --}}
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-sm lg:gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-md lg:text-label-lg text-light-secondary">Program Pemagangan Mahasiswa</span>
                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary">Lowongan Magang Industri</h1>
                    </div>
                    <p class="font-label text-label-md lg:text-label-lg text-light-on-surface-variant tabular-nums">
                        Menampilkan {{ $internships->count() }} lowongan aktif
                    </p>
                </div>

                <form
                    method="GET"
                    action="{{ route('internships.index') }}"
                    x-data="{
                        q: @js($search),
                        partner: @js($selectedPartner),
                        submitForm() { this.$el.submit(); }
                    }"
                    class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end p-gutter-md lg:p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant"
                >
                    <div class="lg:col-span-5">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-light-on-surface">Cari Posisi atau Lokasi</span>
                            <div class="relative flex items-center">
                                <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none">search</span>
                                <input
                                    type="search"
                                    name="q"
                                    x-model="q"
                                    value="{{ $search }}"
                                    placeholder="Ketik posisi magang, mitra, atau kota..."
                                    class="w-full rounded border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                                >
                            </div>
                        </label>
                    </div>

                    <div class="lg:col-span-4">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-md text-light-on-surface">Filter Mitra Industri</span>
                            <select
                                name="partner"
                                x-model="partner"
                                @change="submitForm()"
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none"
                            >
                                <option value="">Semua Mitra Industri</option>
                                @foreach ($partners as $partner)
                                    <option value="{{ $partner->slug }}" @selected($selectedPartner === $partner->slug)>
                                        {{ $partner->name }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div class="lg:col-span-3 flex flex-col sm:flex-row gap-gutter-sm">
                        <x-button type="submit" variant="primary" class="flex-1 px-4 py-2.5">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                            <span>Cari</span>
                        </x-button>
                        <x-button :href="route('internships.index')" variant="outline" class="flex-1 px-4 py-2.5 hover:border-light-primary">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">restart_alt</span>
                            <span>Reset</span>
                        </x-button>
                    </div>
                </form>

                @if ($errors->any())
                    <div class="p-gutter-md rounded border border-warning bg-warning-soft text-on-warning-soft font-body text-body-sm">
                        Parameter pencarian tidak valid. Silakan periksa kembali kata kunci atau pilihan mitra.
                    </div>
                @endif
            </div>
        </section>

        {{-- Listings Grid --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-gutter-lg py-gutter-lg lg:py-section">
            @if ($internships->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                    @foreach ($internships as $internship)
                        <x-internship-card :internship="$internship" />
                    @endforeach
                </div>
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-[36px] text-light-on-surface-variant" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-title-lg text-light-primary">Lowongan tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Ubah kata kunci pencarian, pilih mitra industri lain, atau tekan tombol reset.
                    </p>
                    <x-button :href="route('internships.index')" variant="outline" class="mt-2">
                        <span>Tampilkan Semua Lowongan</span>
                    </x-button>
                </div>
            @endif
        </section>
    </div>
@endsection
