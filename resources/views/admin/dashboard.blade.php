@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard')

@section('content')
    {{-- Kartu Statistik Utama (sesuai PRD: jumlah mitra, lowongan aktif, berita) --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md lg:gap-gutter-lg">
        <a href="{{ route('admin.partners.index') }}" class="p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">handshake</span>
            </div>
            <div class="min-w-0">
                <p class="font-body text-body-sm text-light-on-surface-variant">Jumlah Mitra</p>
                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stats['partners'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $stats['active_partners'] }} mitra aktif</p>
            </div>
        </a>

        <a href="{{ route('admin.internships.index') }}" class="p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-accent-soft text-light-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">work</span>
            </div>
            <div class="min-w-0">
                <p class="font-body text-body-sm text-light-on-surface-variant">Lowongan Aktif</p>
                <p class="font-headline text-headline-md text-light-secondary tabular-nums">{{ $stats['active_internships'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">dari {{ $stats['total_internships'] }} total lowongan</p>
            </div>
        </a>

        <a href="{{ route('admin.news.index') }}" class="p-gutter-lg rounded-md bg-light-surface border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-success-soft text-on-success-soft flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">newspaper</span>
            </div>
            <div class="min-w-0">
                <p class="font-body text-body-sm text-light-on-surface-variant">Jumlah Berita</p>
                <p class="font-headline text-headline-md text-light-primary tabular-nums">{{ $stats['news'] }}</p>
                <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $stats['announcements'] }} pengumuman</p>
            </div>
        </a>
    </section>

    {{-- Aksi Cepat & Ringkasan Lowongan Aktif --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
            <div class="p-gutter-md lg:p-gutter-lg border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-light-primary">Lowongan Magang Aktif</h2>
                <a href="{{ route('admin.internships.create') }}" class="inline-flex items-center gap-1 font-label text-label-md text-light-secondary hover:underline shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                    <span>Tambah</span>
                </a>
            </div>

            @if ($recentInternships->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                                <th class="px-4 py-3">Posisi</th>
                                <th class="px-4 py-3">Mitra</th>
                                <th class="px-4 py-3 whitespace-nowrap">Kuota</th>
                                <th class="px-4 py-3 whitespace-nowrap">Batas Daftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                            @foreach ($recentInternships as $internship)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-light-primary">
                                        <a href="{{ route('admin.internships.edit', $internship) }}" class="hover:text-light-secondary">
                                            {{ $internship->title }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-light-on-surface-variant">{{ $internship->partner->name }}</td>
                                    <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $internship->quota }}</td>
                                    <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $internship->deadline->translatedFormat('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                    Belum ada lowongan magang aktif saat ini.
                </div>
            @endif
        </div>

        <div class="lg:col-span-4 rounded-md bg-light-surface border border-light-outline-variant p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary mb-1">Kelola Data Lainnya</h2>
            <a href="{{ route('admin.announcements.index') }}" class="flex items-center justify-between p-3 rounded bg-light-surface-container-low hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="flex items-center gap-2 font-label text-label-lg text-light-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                    Pengumuman
                </span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $stats['announcements'] }}</span>
            </a>
            <a href="{{ route('admin.study-programs.index') }}" class="flex items-center justify-between p-3 rounded bg-light-surface-container-low hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="flex items-center gap-2 font-label text-label-lg text-light-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                    Program Studi
                </span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $stats['study_programs'] }}</span>
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="flex items-center justify-between p-3 rounded bg-light-surface-container-low hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="flex items-center gap-2 font-label text-label-lg text-light-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">science</span>
                    Fasilitas
                </span>
                <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">{{ $stats['facilities'] }}</span>
            </a>
            <a href="{{ route('admin.profile.edit') }}" class="flex items-center justify-between p-3 rounded bg-light-surface-container-low hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="flex items-center gap-2 font-label text-label-lg text-light-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">article</span>
                    Sambutan & Visi-Misi
                </span>
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
            </a>
        </div>
    </section>
@endsection
