<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SupabaseStorage
{
    public function publicUrl(string $path): string
    {
        $path = ltrim($path, '/');

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return $this->baseUrl().'/storage/v1/object/public/'.$this->bucket().'/'.$this->encodePath($path);
    }

    public function upload(UploadedFile $file): string
    {
        $key = config('services.supabase.secret_key');
        if (! $key) {
            throw new RuntimeException('SUPABASE_SECRET_KEY must be configured to upload report images.');
        }

        $contents = file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Unable to read the uploaded report image.');
        }

        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $path = Str::uuid().'.'.strtolower($file->guessExtension() ?: 'bin');

        Http::withHeaders([
            'apikey' => $key,
            'Authorization' => 'Bearer '.$key,
            'Content-Type' => $mimeType,
            'x-upsert' => 'false',
        ])->withBody($contents, $mimeType)
            ->post($this->objectUrl($path))
            ->throw();

        return $path;
    }

    public function delete(string $path): void
    {
        $path = ltrim($path, '/');

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);

            return;
        }

        $key = config('services.supabase.secret_key');
        if (! $key) {
            throw new RuntimeException('SUPABASE_SECRET_KEY must be configured to delete report images.');
        }

        Http::withHeaders([
            'apikey' => $key,
            'Authorization' => 'Bearer '.$key,
        ])->delete($this->baseUrl().'/storage/v1/object/'.$this->bucket(), [
            'prefixes' => [ltrim($path, '/')],
        ])->throw();
    }

    private function objectUrl(string $path): string
    {
        return $this->baseUrl().'/storage/v1/object/'.$this->bucket().'/'.$this->encodePath($path);
    }

    private function baseUrl(): string
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $url = preg_replace('#/rest/v1$#', '', $url);

        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('A valid SUPABASE_URL must be configured.');
        }

        return $url;
    }

    private function bucket(): string
    {
        $bucket = trim((string) config('services.supabase.storage_bucket'), '/');

        if ($bucket === '') {
            throw new RuntimeException('SUPABASE_STORAGE_BUCKET must be configured.');
        }

        return rawurlencode($bucket);
    }

    private function encodePath(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))));
    }
}
