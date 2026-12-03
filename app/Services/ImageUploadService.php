<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

/**
 * Handles safe storage and removal of public images (e.g. product images).
 */
class ImageUploadService
{
    private const DISK = 'public';

    /** Allowed MIME types (detected from file content) => stored extension. */
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Validate the file by its real content, then store it under a random name.
     *
     * @return string Relative path on the public disk (e.g. products/2026/12/uuid.jpg)
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $extension = $this->resolveExtension($file);

        $filename = Str::uuid()->toString() . '.' . $extension;
        $folder   = trim($directory, '/') . '/' . now()->format('Y/m');

        $path = Storage::disk(self::DISK)->putFileAs($folder, $file, $filename);

        if ($path === false) {
            throw new RuntimeException('Failed to store the uploaded image.');
        }

        return $path;
    }

    /**
     * Delete a stored image. Ignores empty values and legacy external URLs.
     */
    public function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        Storage::disk(self::DISK)->delete($path);
    }

    /**
     * Detect the real image type from the file content (never trust client MIME/extension).
     */
    private function resolveExtension(UploadedFile $file): string
    {
        $info = @getimagesize($file->getRealPath());

        if ($info === false || ! isset(self::ALLOWED[$info['mime']])) {
            throw ValidationException::withMessages([
                'image' => ['The uploaded file is not a valid JPEG, PNG or WEBP image.'],
            ]);
        }

        return self::ALLOWED[$info['mime']];
    }
}