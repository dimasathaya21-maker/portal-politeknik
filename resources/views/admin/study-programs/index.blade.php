@extends('layouts.admin')

@section('title', 'Program Studi')
@section('heading', 'Program Studi')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola daftar program studi unggulan yang tampil di beranda.
        </p>
        <x-button :href="route('admin.study-programs.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Program Studi</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($studyPrograms->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Program Studi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jenjang</th>
                            <th class="px-4 py-3 whitespace-nowrap">Akreditasi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Urutan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($studyPrograms as $program)
                            <tr>
                                <td class="px-4 py-3 min-w-[200px]">
                                    <p class="font-medium text-light-primary">{{ $program->name }}</p>
                                    @if ($program->code)
                                        <p class="font-mono text-mono-md text-light-on-surface-variant">{{ $program->code }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">{{ $program->level }}</td>
                                <td class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">{{ $program->accreditation ?: '—' }}</td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $program->sort_order }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$program->is_active ? 'success' : 'warning'">
                                        {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.study-programs.destroy', $program)), title: @js($program->name) })"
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
                Belum ada data program studi.
            </div>
        @endif
    </div>

    @if ($studyPrograms->hasPages())
        <div>{{ $studyPrograms->links() }}</div>
    @endif
@endsection
