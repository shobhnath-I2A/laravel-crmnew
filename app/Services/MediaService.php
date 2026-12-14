<?php

namespace App\Services;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function upload(UploadedFile $file, string $folder, string $disk = 'public'): string {
        $folder = trim($folder, '/');
        $filename = Str::uuid() . '.' . $file->extension();
        return $file->storeAs(
            'crm/' . $folder,
            $filename,
            $disk
        );
    }
    public function delete(?string $path, string $disk = 'public'): bool
    {
        if (!$path) {
            return false;
        }

        return Storage::disk($disk)->delete($path);
    }

    public function url(?string $path, string $disk = 'public'): ?string
    {
        if (!$path || !Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }
}
