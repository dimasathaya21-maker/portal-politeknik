@php
    $isEdit = $article->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Judul Berita <span class="text-light-secondary">*</span></span>
        <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="title" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Kategori</span>
        <input type="text" name="category" value="{{ old('category', $article->category) }}" placeholder="Contoh: Inovasi Riset" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="category" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Penulis</span>
        <input type="text" name="author" value="{{ old('author', $article->author) }}" placeholder="Contoh: Humas Kampus" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="author" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Publikasi</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="published_at" />
    </label>

    <div class="flex flex-col gap-gutter-xs">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Gambar Berita (JPG/PNG/WebP, maks. 2 MB)</span>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-light-primary-container file:text-light-primary file:font-label file:text-label-md">
        </label>
        <x-admin.field-error name="image" />
        @if ($isEdit && $article->image_path)
            <div class="flex items-center gap-3 pt-1">
                <img src="{{ str_starts_with($article->image_path, 'http') ? $article->image_path : asset($article->image_path) }}" alt="{{ $article->title }}" class="w-16 h-12 object-cover rounded border border-light-outline-variant">
                <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
                    <span>Hapus gambar</span>
                </label>
            </div>
        @endif
    </div>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Ringkasan Singkat</span>
    <textarea name="excerpt" rows="2" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('excerpt', $article->excerpt) }}</textarea>
    <x-admin.field-error name="excerpt" />
</label>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Isi Berita <span class="text-light-secondary">*</span></span>
    <textarea name="content" rows="6" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('content', $article->content) }}</textarea>
    <span class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</span>
    <x-admin.field-error name="content" />
</label>

<label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
    <span>Publikasikan berita ini</span>
</label>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.news.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</x-button>
</div>
