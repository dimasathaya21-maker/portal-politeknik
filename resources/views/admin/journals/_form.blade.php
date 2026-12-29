@php
    $isEdit = $journal->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Nama Jurnal <span class="text-light-secondary">*</span></span>
        <input type="text" name="name" value="{{ old('name', $journal->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="name" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">ISSN</span>
        <input type="text" name="issn" value="{{ old('issn', $journal->issn) }}" placeholder="Contoh: 2721-1045" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="issn" />
    </label>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Deskripsi Jurnal <span class="text-light-secondary">*</span></span>
    <textarea name="description" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('description', $journal->description) }}</textarea>
    <x-admin.field-error name="description" />
</label>

<div class="flex flex-col gap-gutter-xs">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Sampul Jurnal (JPG/PNG/WebP, maks. 2 MB)</span>
        <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-light-primary-container file:text-light-primary file:font-label file:text-label-md">
    </label>
    <x-admin.field-error name="cover_image" />
    @if ($isEdit && $journal->cover_image)
        <div class="flex items-center gap-3 pt-1">
            <img src="{{ str_starts_with($journal->cover_image, 'http') ? $journal->cover_image : asset($journal->cover_image) }}" alt="{{ $journal->name }}" class="w-16 h-16 object-cover rounded border border-light-outline-variant">
            <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                <input type="checkbox" name="remove_cover_image" value="1" class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
                <span>Hapus sampul</span>
            </label>
        </div>
    @endif
</div>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.journals.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jurnal' }}</x-button>
</div>
