<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

trait HasMediaUrl
{
    public function mediaUrl(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $disk = (string) config('filesystems.media_disk', config('filesystems.default', 'public'));

        try {
            return Storage::disk($disk)->url($path);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
