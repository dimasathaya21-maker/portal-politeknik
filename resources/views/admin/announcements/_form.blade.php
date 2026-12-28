@php
    $isEdit = $announcement->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Judul Pengumuman <span class="text-light-secondary">*</span></span>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="title" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Publikasi</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="published_at" />
    </label>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Ringkasan Singkat</span>
    <textarea name="summary" rows="2" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('summary', $announcement->summary) }}</textarea>
    <x-admin.field-error name="summary" />
</label>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Isi Pengumuman <span class="text-light-secondary">*</span></span>
    <textarea name="content" rows="6" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('content', $announcement->content) }}</textarea>
    <span class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</span>
    <x-admin.field-error name="content" />
</label>

<div class="flex flex-col sm:flex-row gap-gutter-md">
    <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
        <input type="checkbox" name="is_important" value="1" @checked(old('is_important', $announcement->is_important)) class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
        <span>Tandai sebagai penting</span>
    </label>

    <label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $announcement->is_published)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
        <span>Publikasikan pengumuman ini</span>
    </label>
</div>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.announcements.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</x-button>
</div>
