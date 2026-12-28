@extends('layouts.admin')

@section('title', 'Lowongan Magang')
@section('heading', 'Lowongan Magang')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Lowongan tampil di publik jika dipublikasikan, mitranya aktif, dan batas daftar belum lewat.
        </p>
        <x-button :href="route('admin.internships.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Lowongan</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($internships->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Posisi</th>
                            <th class="px-4 py-3">Mitra</th>
                            <th class="px-4 py-3 whitespace-nowrap">Kuota</th>
                            <th class="px-4 py-3 whitespace-nowrap">Batas Daftar</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status Publik</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($internships as $internship)
                            @php
                                $isExpired = $internship->deadline->isBefore(today());
                                $partnerActive = (bool) $internship->partner?->is_active;
                                $isVisible = $internship->is_published && $partnerActive && ! $isExpired;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 min-w-[200px]">
                                    <p class="font-medium text-light-primary">{{ $internship->title }}</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $internship->location }}</p>
                                </td>
                                <td class="px-4 py-3 text-light-on-surface-variant">
                                    {{ $internship->partner->name }}
                                    @if (! $partnerActive)
                                        <span class="block font-label text-label-sm text-light-secondary">(Mitra nonaktif)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $internship->quota }}</td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $internship->deadline->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($isVisible)
                                        <x-badge variant="success">Tampil</x-badge>
                                    @elseif (! $internship->is_published)
                                        <x-badge variant="warning">Draf</x-badge>
                                    @elseif ($isExpired)
                                        <x-badge variant="accent">Berakhir</x-badge>
                                    @else
                                        <x-badge variant="warning">Tersembunyi</x-badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.internships.edit', $internship) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.internships.destroy', $internship)), title: @js($internship->title) })"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-accent/40 text-light-secondary hover:bg-accent-soft font-label text-label-md cursor-pointer"
                                        >
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">
                Belum ada data lowongan magang.
            </div>
        @endif
    </div>

    @if ($internships->hasPages())
        <div>{{ $internships->links() }}</div>
    @endif
@endsection
