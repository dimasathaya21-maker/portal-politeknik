@extends('layouts.admin')

@section('title', 'Jurnal Ilmiah')
@section('heading', 'Jurnal Ilmiah')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola katalog jurnal ilmiah yang tampil di halaman publik.
        </p>
        <x-button :href="route('admin.journals.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Jurnal</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($journals->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Jurnal</th>
                            <th class="px-4 py-3 whitespace-nowrap">ISSN</th>
                            <th class="px-4 py-3 whitespace-nowrap">Edisi</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($journals as $journal)
                            <tr>
                                <td class="px-4 py-3 min-w-[240px]">
                                    <div class="flex items-center gap-3">
                                        @if ($journal->cover_image)
                                            <img
                                                src="{{ str_starts_with($journal->cover_image, 'http') ? $journal->cover_image : asset($journal->cover_image) }}"
                                                alt="{{ $journal->name }}"
                                                class="w-12 h-12 rounded object-cover border border-light-outline-variant shrink-0"
                                            >
                                        @else
                                            <div class="w-12 h-12 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu_book</span>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="font-medium text-light-primary">{{ $journal->name }}</p>
                                            <p class="font-mono text-mono-md text-light-on-surface-variant truncate max-w-[260px]">{{ $journal->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap tabular-nums">{{ $journal->issn ?: '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a href="{{ route('admin.issues.index', ['journal_id' => $journal->id]) }}" class="hover:underline">
                                        <x-badge variant="primary" :tabular="true">{{ $journal->issues_count }} Edisi</x-badge>
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('journals.show', $journal->slug) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                                            <span>Lihat</span>
                                        </a>
                                        <a href="{{ route('admin.journals.edit', $journal) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.journals.destroy', $journal)), title: @js($journal->name) })"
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
                Belum ada jurnal ilmiah.
            </div>
        @endif
    </div>

    @if ($journals->hasPages())
        <div>{{ $journals->links() }}</div>
    @endif
@endsection
