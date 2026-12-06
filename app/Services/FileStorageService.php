<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorageService
{
    public function publicDisk(): string
    {
        return (string) config('filesystems.uploads.public_disk', 'public');
    }

    public function privateDisk(): string
    {
        return (string) config('filesystems.uploads.private_disk', 'local');
    }

    /**
     * Store an uploaded image/public asset with a safe UUID filename.
     */
    public function storePublic(UploadedFile $file, string $directory): string
    {
        return $this->storeOnDisk($file, $directory, $this->publicDisk());
    }

    /**
     * Store a private document (e.g., supporting letter) with a safe UUID filename.
     */
    public function storePrivate(UploadedFile $file, string $directory): string
    {
        return $this->storeOnDisk($file, $directory, $this->privateDisk());
    }

    public function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $disk = $this->publicDisk();
        $config = config("filesystems.disks.{$disk}", []);

        if (($config['driver'] ?? null) === 'local' && ! file_exists(public_path('storage'))) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    public function deletePublic(?string $path): void
    {
        $this->deleteFromDisk($path, $this->publicDisk());
    }

    public function deletePrivate(?string $path): void
    {
        $this->deleteFromDisk($path, $this->privateDisk());
    }

    public function downloadPrivate(string $path, ?string $downloadName = null): StreamedResponse
    {
        $disk = Storage::disk($this->privateDisk());
        abort_unless($disk->exists($path), 404, 'Dokumen tidak ditemukan.');

        return $disk->download($path, $downloadName ?: basename($path));
    }

    private function storeOnDisk(UploadedFile $file, string $directory, string $disk): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin');
        $safeFilename = Str::uuid()->toString().'.'.$extension;
        $cleanDir = trim($directory, '/');

        return Storage::disk($disk)->putFileAs($cleanDir, $file, $safeFilename);
    }

    private function deleteFromDisk(?string $path, string $disk): void
    {
        if (! $path) {
            return;
        }

        $storage = Storage::disk($disk);
        if ($storage->exists($path)) {
            $storage->delete($path);
        }
    }
}
