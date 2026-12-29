<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorage
{
    public static function usesSupabase(): bool
    {
        return config('filesystems.media_disk') === 'supabase';
    }

    /**
     * Upload gambar ke Supabase Storage (online) atau disk public (lokal).
     * Mengembalikan URL publik penuh (Supabase) atau path relatif 'storage/...' (lokal).
     */
    public static function upload(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');

        if (! static::usesSupabase()) {
            $path = $file->store($directory, 'public');

            return 'storage/'.$path;
        }

        [$baseUrl, $serviceKey, $bucket] = static::supabaseConfig();

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $objectPath = $directory.'/'.Str::uuid()->toString().'.'.$extension;
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Gagal membaca file yang diunggah.');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.$serviceKey,
            'apikey' => $serviceKey,
            'x-upsert' => 'true',
        ])
            ->withBody($contents, $file->getMimeType() ?: 'application/octet-stream')
            ->post("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengunggah file ke Supabase Storage (HTTP '.$response->status().').');
        }

        return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }

    /**
     * Hapus file yang sebelumnya diunggah (aman mengabaikan aset statis di public/images).
     */
    public static function delete(?string $storedPath): void
    {
        if (! $storedPath) {
            return;
        }

        if (str_starts_with($storedPath, 'storage/')) {
            Storage::disk('public')->delete(substr($storedPath, strlen('storage/')));

            return;
        }

        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');
        $bucket = trim((string) config('services.supabase.bucket', 'media'), '/');

        if ($baseUrl === '' || $serviceKey === '' || $bucket === '') {
            return;
        }

        $publicPrefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

        if (! str_starts_with($storedPath, $publicPrefix)) {
            return;
        }

        $objectPath = substr($storedPath, strlen($publicPrefix));

        Http::withHeaders([
            'Authorization' => 'Bearer '.$serviceKey,
            'apikey' => $serviceKey,
        ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private static function supabaseConfig(): array
    {
        $baseUrl = rtrim((string) config('services.supabase.url'), '/');
        $serviceKey = (string) config('services.supabase.service_key');
        $bucket = trim((string) config('services.supabase.bucket', 'media'), '/');

        if ($baseUrl === '' || $serviceKey === '' || $bucket === '') {
            throw new RuntimeException(
                'SUPABASE_URL, SUPABASE_SERVICE_ROLE_KEY, dan SUPABASE_STORAGE_BUCKET wajib diisi di environment variable Vercel.'
            );
        }

        return [$baseUrl, $serviceKey, $bucket];
    }
}
