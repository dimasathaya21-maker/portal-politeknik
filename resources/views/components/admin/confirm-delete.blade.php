<div
    x-data="{ open: false, actionUrl: '', itemTitle: '' }"
    @open-delete-modal.window="open = true; actionUrl = $event.detail.url; itemTitle = $event.detail.title || 'data ini'"
    @keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
>
    <div
        x-show="open"
        x-transition.opacity.duration.150ms
        @click="open = false"
        class="fixed inset-0 bg-black/50"
    ></div>

    <div
        x-show="open"
        x-transition.opacity.duration.150ms
        class="relative z-10 w-full max-w-md rounded-lg bg-light-surface border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md"
    >
        <div class="flex items-start gap-gutter-md">
            <div class="w-10 h-10 rounded-full bg-accent-soft text-light-secondary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
            </div>
            <div class="flex flex-col gap-1 min-w-0">
                <h2 id="delete-modal-title" class="font-headline text-title-lg text-light-primary">Konfirmasi Hapus</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Apakah Anda yakin ingin menghapus <strong class="text-light-on-surface" x-text="itemTitle"></strong>? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form :action="actionUrl" method="POST" class="flex flex-col-reverse sm:flex-row sm:justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            @csrf
            @method('DELETE')
            <x-button type="button" variant="outline" @click="open = false">
                Batal
            </x-button>
            <x-button type="submit" variant="accent">
                Ya, Hapus
            </x-button>
        </form>
    </div>
</div>
