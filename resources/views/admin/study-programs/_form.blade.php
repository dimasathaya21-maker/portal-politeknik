@php
    $isEdit = $studyProgram->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Nama Program Studi <span class="text-light-secondary">*</span></span>
        <input type="text" name="name" value="{{ old('name', $studyProgram->name) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="name" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Kode</span>
        <input type="text" name="code" value="{{ old('code', $studyProgram->code) }}" placeholder="Contoh: TRPL-D4" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="code" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Jenjang <span class="text-light-secondary">*</span></span>
        <input type="text" name="level" value="{{ old('level', $studyProgram->level) }}" required placeholder="Contoh: D4 · Sarjana Terapan" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="level" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Jurusan / Fakultas</span>
        <input type="text" name="faculty" value="{{ old('faculty', $studyProgram->faculty) }}" placeholder="Contoh: Jurusan Teknik Informatika" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="faculty" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Akreditasi</span>
        <input type="text" name="accreditation" value="{{ old('accreditation', $studyProgram->accreditation) }}" placeholder="Contoh: Akreditasi Unggul" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="accreditation" />
    </label>

    <div class="grid grid-cols-2 gap-gutter-md">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Ikon (Material)</span>
            <input type="text" name="icon" value="{{ old('icon', $studyProgram->icon) }}" placeholder="code" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="icon" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Urutan</span>
            <input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $studyProgram->sort_order) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="sort_order" />
        </label>
    </div>
</div>

<label class="flex flex-col gap-gutter-xs">
    <span class="font-label text-label-md text-light-on-surface">Deskripsi Singkat <span class="text-light-secondary">*</span></span>
    <textarea name="description" rows="3" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">{{ old('description', $studyProgram->description) }}</textarea>
    <x-admin.field-error name="description" />
</label>

<label class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $studyProgram->is_active)) class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
    <span>Aktif (tampil di halaman publik)</span>
</label>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.study-programs.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</x-button>
</div>
