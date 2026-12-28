@php
    $isEdit = $partner->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Nama Mitra <span class="text-light-secondary">*</span></span>
        <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="name" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Bidang Usaha <span class="text-light-secondary">*</span></span>
        <input type="text" name="sector" value="{{ old('sector', $partner->sector) }}" required placeholder="Contoh: Teknologi Informasi & Cloud" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="sector" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Situs Web</span>
        <input type="url" name="website" value="{{ old('website', $partner->website) }}" placeholder="https://contoh.co.id" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="website" />
    </label>

    <div class="flex flex-col gap-gutter-xs">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Logo Mitra (JPG/PNG/WebP, maks. 1 MB)</span>
            <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-body text-body-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-light-primary-container file:text-light-primary file:font-label file:text-label-md">
        </label>
        <x-admin.field-error name="logo" />
        @if ($isEdit && $partner->logo_path)
            <div class="flex items-center gap-3 pt-1">
                <x-partner-logo :partner="$partner" size="sm" />
                <label class="inline-flex items-center gap-2 font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                    <input type="checkbox" name="remove_logo" value="1" class="rounded border-light-outline-variant text-light-secondary focus:ring-light-secondary">
                    <span>Hapus logo saat ini</span>
                </label>
            </div>
        @endif
    </div>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Alamat</span>
    <textarea name="address" rows="2" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('address', $partner->address) }}</textarea>
    <x-admin.field-error name="address" />
</label>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Deskripsi Singkat</span>
    <textarea name="description" rows="3" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('description', $partner->description) }}</textarea>
    <x-admin.field-error name="description" />
</label>

<label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->is_active)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
    <span>Mitra aktif (tampil di halaman publik dan lowongan magangnya dapat ditampilkan)</span>
</label>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.partners.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Mitra' }}</x-button>
</div>
