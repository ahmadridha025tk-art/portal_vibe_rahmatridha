<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesMediaUpload
{
    protected function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', config('filesystems.default', 'public'));
    }

    protected function storeMedia(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, $this->mediaDisk());
    }

    protected function deleteMedia(?string $path): void
    {
        if (! $path) {
            return;
        }

        // Only delete files managed on the configured media disk (skip external URLs).
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return;
        }

        Storage::disk($this->mediaDisk())->delete($path);
    }

    protected function mediaUrl(?string $path, ?string $fallback = null): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $disk = $this->mediaDisk();

        try {
            return Storage::disk($disk)->url($path);
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
