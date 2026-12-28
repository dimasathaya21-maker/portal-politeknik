@if (session('status'))
    <div role="status" class="flex items-start gap-gutter-sm p-gutter-md rounded-md border border-success/30 bg-success-soft text-on-success-soft font-body text-body-md">
        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
        <span>{{ session('status') }}</span>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="flex items-start gap-gutter-sm p-gutter-md rounded-md border border-warning/40 bg-warning-soft text-on-warning-soft font-body text-body-md">
        <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">warning</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="flex flex-col gap-1 p-gutter-md rounded-md border border-accent/40 bg-accent-soft text-on-accent-soft font-body text-body-sm">
        <div class="flex items-center gap-gutter-sm font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>
            <span>Periksa kembali isian formulir berikut:</span>
        </div>
        <ul class="list-disc pl-6 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
