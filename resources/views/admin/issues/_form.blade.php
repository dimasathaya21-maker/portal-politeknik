@php
    $isEdit = $issue->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
    <label class="flex flex-col gap-gutter-xs md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Jurnal <span class="text-light-secondary">*</span></span>
        <select name="journal_id" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <option value="">Pilih jurnal</option>
            @foreach ($journals as $journal)
                <option value="{{ $journal->id }}" @selected((int) old('journal_id', $issue->journal_id) === $journal->id)>
                    {{ $journal->name }}
                </option>
            @endforeach
        </select>
        <x-admin.field-error name="journal_id" />
    </label>

    <label class="flex flex-col gap-gutter-xs md:col-span-2">
        <span class="font-label text-label-md text-light-on-surface">Judul Edisi <span class="text-light-secondary">*</span></span>
        <input type="text" name="title" value="{{ old('title', $issue->title) }}" required placeholder="Contoh: Inovasi Otomasi dan Efisiensi Energi Manufaktur" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="title" />
    </label>

    <div class="grid grid-cols-3 gap-gutter-sm md:col-span-2">
        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Volume <span class="text-light-secondary">*</span></span>
            <input type="number" name="volume" min="1" max="9999" value="{{ old('volume', $issue->volume) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="volume" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Nomor <span class="text-light-secondary">*</span></span>
            <input type="number" name="number" min="1" max="999" value="{{ old('number', $issue->number) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="number" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-light-on-surface">Tahun <span class="text-light-secondary">*</span></span>
            <input type="number" name="year" min="1900" max="2100" value="{{ old('year', $issue->year) }}" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
            <x-admin.field-error name="year" />
        </label>
    </div>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">URL Berkas (PDF / Tautan Eksternal)</span>
        <input type="url" name="file_url" value="{{ old('file_url', $issue->file_url) }}" placeholder="https://contoh.ac.id/jurnal/edisi-1.pdf" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="file_url" />
    </label>

    <label class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface">Tanggal Terbit</span>
        <input type="datetime-local" name="published_at" value="{{ old('published_at', $issue->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
        <x-admin.field-error name="published_at" />
    </label>
</div>

<div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
    <x-button :href="route('admin.issues.index')" variant="outline">Batal</x-button>
    <x-button type="submit" variant="primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Edisi' }}</x-button>
</div>
