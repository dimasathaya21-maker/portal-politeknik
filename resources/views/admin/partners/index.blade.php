@extends('layouts.admin')

@section('title', 'Mitra Industri')
@section('heading', 'Mitra Industri')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola data perusahaan mitra, logo, situs web, dan status keaktifan.
        </p>
        <x-button :href="route('admin.partners.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Mitra</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($partners->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Mitra</th>
                            <th class="px-4 py-3">Bidang</th>
                            <th class="px-4 py-3 whitespace-nowrap">Lowongan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($partners as $partner)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3 min-w-[200px]">
                                        <x-partner-logo :partner="$partner" size="sm" />
                                        <div class="min-w-0">
                                            <p class="font-medium text-light-primary truncate">{{ $partner->name }}</p>
                                            @if ($partner->website)
                                                <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="font-body text-body-sm text-light-on-surface-variant hover:text-light-secondary truncate block">
                                                    {{ $partner->website_display }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-light-on-surface-variant">{{ $partner->sector }}</td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $partner->internships_count }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$partner->is_active ? 'success' : 'warning'">
                                        {{ $partner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.partners.edit', $partner) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.partners.destroy', $partner)), title: @js($partner->name) })"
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
                Belum ada data mitra industri.
            </div>
        @endif
    </div>

    @if ($partners->hasPages())
        <div>{{ $partners->links() }}</div>
    @endif
@endsection
