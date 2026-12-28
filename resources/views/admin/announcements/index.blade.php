@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('heading', 'Pengumuman Kampus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola pengumuman akademik dan informasi resmi kampus.
        </p>
        <x-button :href="route('admin.announcements.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Pengumuman</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($announcements->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Prioritas</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($announcements as $announcement)
                            <tr>
                                <td class="px-4 py-3 min-w-[220px]">
                                    <p class="font-medium text-light-primary">{{ $announcement->title }}</p>
                                </td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $announcement->published_at?->translatedFormat('d M Y') ?: '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($announcement->is_important)
                                        <x-badge variant="accent">Penting</x-badge>
                                    @else
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Biasa</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$announcement->is_published ? 'success' : 'warning'">
                                        {{ $announcement->is_published ? 'Terbit' : 'Draf' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.announcements.destroy', $announcement)), title: @js($announcement->title) })"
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
                Belum ada pengumuman.
            </div>
        @endif
    </div>

    @if ($announcements->hasPages())
        <div>{{ $announcements->links() }}</div>
    @endif
@endsection
