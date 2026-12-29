@php
    $isEdit = $facility->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Nama Fasilitas <span class="text-light-secondary">*</span></span>
        <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="name" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Urutan</span>
        <input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $facility->sort_order) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="sort_order" />
    </label>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Deskripsi Singkat <span class="text-light-secondary">*</span></span>
    <textarea name="description" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('description', $facility->description) }}</textarea>
    <x-admin.field-error name="description" />
</label>

<div class="flex flex-col gap-gutter-xs">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Foto Fasilitas (JPG/PNG/WebP, maks. 2 MB)</span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-light-primary-container file:text-light-primary file:font-label file:text-label-md">
    </label>
    <x-admin.field-error name="image" />
    @if ($isEdit && $facility->image_path)
        <div class="flex items-center gap-3 pt-1">
            <img src="{{ str_starts_with($facility->image_path, 'http') ? $facility->image_path : asset($facility->image_path) }}" alt="{{ $facility->name }}" class="w-16 h-12 object-cover rounded border border-light-outline-variant">
            <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
                <span>Hapus foto</span>
            </label>
        </div>
    @endif
</div>

<label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
    <span>Aktif (tampil di halaman publik)</span>
</label>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.facilities.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</x-button>
</div>
