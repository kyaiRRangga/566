<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('isPdfUrl')) {
    /**
     * Tentukan apakah nilai adalah URL/file PDF.
     */
    function isPdfUrl(mixed $value): bool
    {
        if (blank($value)) {
            return false;
        }

        $path = parse_url((string) $value, PHP_URL_PATH);

        return pathinfo((string) $path, PATHINFO_EXTENSION) === 'pdf';
    }
}

if (! function_exists('resolveMediaUrl')) {
    /**
     * Ubah nilai kolom lampiran menjadi URL yang bisa dirender.
     * - File yang di-upload (bukan URL penuh) di-resolve ke URL storage.
     * - URL eksternal dibiarkan apa adanya.
     */
    function resolveMediaUrl(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $value = (string) $value;

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return Storage::disk(config('filament.default_filesystem_disk'))->url($value);
    }
}
