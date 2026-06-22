<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class R2StorageService
{
    public function putUploadedFile(UploadedFile $file, string $directory): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'bin';
        $name = Str::uuid().'.'.$extension;

        return $file->storeAs(trim($directory, '/'), $name, [
            'disk' => 's3',
            'visibility' => 'public',
        ]);
    }

    public function putContents(string $path, string $contents): string
    {
        Storage::disk('s3')->put($path, $contents, 'public');

        return $path;
    }

    public function url(?string $path): ?string
    {
        return $path ? Storage::disk('s3')->url($path) : null;
    }
}
