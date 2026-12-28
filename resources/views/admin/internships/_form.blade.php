@php
    $isEdit = $internship->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Judul Posisi <span class="text-light-secondary">*</span></span>
        <input type="text" name="title" value="{{ old('title', $internship->title) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="title" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Mitra Industri <span class="text-light-secondary">*</span></span>
        <select name="partner_id" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <option value="">Pilih Mitra Industri</option>
            @foreach ($partners as $partner)
                <option value="{{ $partner->id }}" @selected((int) old('partner_id', $internship->partner_id) === $partner->id)>
                    {{ $partner->name }}{{ $partner->is_active ? '' : ' (Nonaktif)' }}
                </option>
            @endforeach
        </select>
        <x-admin.field-error name="partner_id" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Lokasi <span class="text-light-secondary">*</span></span>
        <input type="text" name="location" value="{{ old('location', $internship->location) }}" required placeholder="Contoh: Jakarta Selatan" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="location" />
    </label>

    <div class="grid grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Kuota (min. 1) <span class="text-light-secondary">*</span></span>
            <input type="number" name="quota" min="1" max="1000" value="{{ old('quota', $internship->quota) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="quota" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Batas Daftar <span class="text-light-secondary">*</span></span>
            <input type="date" name="deadline" value="{{ old('deadline', $internship->deadline?->format('Y-m-d')) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="deadline" />
        </label>
    </div>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Tautan Pendaftaran</span>
    <input type="url" name="apply_url" value="{{ old('apply_url', $internship->apply_url) }}" placeholder="https://karir.mitra.co.id/..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
    <x-admin.field-error name="apply_url" />
</label>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Deskripsi Pekerjaan <span class="text-light-secondary">*</span></span>
    <textarea name="description" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('description', $internship->description) }}</textarea>
    <span class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan satu baris kosong.</span>
    <x-admin.field-error name="description" />
</label>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Syarat Pendaftaran <span class="text-light-secondary">*</span></span>
    <textarea name="requirements" rows="4" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('requirements', $internship->requirements) }}</textarea>
    <span class="font-body text-body-sm text-light-on-surface-variant">Tulis satu syarat per baris.</span>
    <x-admin.field-error name="requirements" />
</label>

<label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $internship->is_published)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
    <span>Publikasikan lowongan ini</span>
</label>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.internships.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Lowongan' }}</x-button>
</div>
