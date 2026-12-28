@extends('layouts.admin')

@section('title', 'Berita')
@section('heading', 'Berita Kampus')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
        <p class="font-body text-body-md text-light-on-surface-variant">
            Kelola artikel berita dan liputan kegiatan kampus.
        </p>
        <x-button :href="route('admin.news.create')" variant="accent" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Berita</span>
        </x-button>
    </div>

    <div class="rounded-md bg-light-surface border border-light-outline-variant overflow-hidden">
        @if ($newsItems->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-label text-label-md text-light-on-surface-variant">
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3 whitespace-nowrap">Kategori</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                        @foreach ($newsItems as $article)
                            <tr>
                                <td class="px-4 py-3 min-w-[220px]">
                                    <p class="font-medium text-light-primary">{{ $article->title }}</p>
                                    @if ($article->author)
                                        <p class="font-body text-body-sm text-light-on-surface-variant">{{ $article->author }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-light-on-surface-variant whitespace-nowrap">{{ $article->category ?: '—' }}</td>
                                <td class="px-4 py-3 tabular-nums whitespace-nowrap">{{ $article->published_at?->translatedFormat('d M Y') ?: '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-badge :variant="$article->is_published ? 'success' : 'warning'">
                                        {{ $article->is_published ? 'Terbit' : 'Draf' }}
                                    </x-badge>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.news.edit', $article) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                            <span>Edit</span>
                                        </a>
                                        <button
                                            type="button"
                                            @click="$dispatch('open-delete-modal', { url: @js(route('admin.news.destroy', $article)), title: @js($article->title) })"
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
                Belum ada berita.
            </div>
        @endif
    </div>

    @if ($newsItems->hasPages())
        <div>{{ $newsItems->links() }}</div>
    @endif
@endsection
