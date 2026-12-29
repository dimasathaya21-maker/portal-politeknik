@extends('layouts.admin')

@section('title', 'Edisi Terbit')
@section('heading', 'Edisi Terbit')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola volume, nomor, tahun, dan tautan berkas setiap edisi jurnal.
        </p>
        <x-button :href="route('admin.issues.create', $selectedJournalId ? ['journal_id' => $selectedJournalId] : [])" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Edisi</span>
        </x-button>
    </div>

    <form method="GET" action="{{ route('admin.issues.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm">
        <label class="flex items-center gap-2 min-w-0">
            <span class="font-label text-label-md text-light-on-surface-variant shrink-0">Filter Jurnal:</span>
            <select name="journal_id" onchange="this.form.submit()" class="w-full sm:w-auto min-w-[220px] rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                <option value="">Semua Jurnal</option>
                @foreach ($journals as $journal)
                    <option value="{{ $journal->id }}" @selected($selectedJournalId === $journal->id)>
                        {{ $journal->name }}
                    </option>
                @endforeach
            </select>
        </label>
        @if ($selectedJournalId)
            <x-button :href="route('admin.issues.index')" variant="outline" class="self-start sm:self-auto">Reset</x-button>
        @endif
    </form>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($issues->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Judul Edisi</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jurnal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Vol / No / Tahun</th>
                            <th class="px-4 py-3 whitespace-nowrap">Terbit</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($issues as $issue)
                            <tr>
                                <td class="px-4 py-3 min-w-[220px]">
                                    <p class="font-medium text-light-primary">{{ $issue->title }}</p>
                                    @if ($issue->file_url)
                                        <a href="{{ $issue->file_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-body text-body-sm text-light-secondary hover:underline mt-0.5">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">open_in_new</span>
                                            <span>Berkas PDF</span>
                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">{{ $issue->journal->name }}</td>
                                <td class="px-4 py-3 font-mono text-mono-md text-light-on-surface-variant whitespace-nowrap tabular-nums">
                                    Vol. {{ $issue->volume }} No. {{ $issue->number }} ({{ $issue->year }})
                                </td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $issue->published_at?->translatedFormat('d M Y') ?: '—' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.issues.edit', $issue) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.issues.destroy', $issue)), title: @js($issue->title) })"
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
                Belum ada edisi terbit.
            </div>
        @endif
    </div>

    @if ($issues->hasPages())
        <div>{{ $issues->links() }}</div>
    @endif
@endsection
