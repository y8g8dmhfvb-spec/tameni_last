<?php

namespace App\Services;

use App\Models\Insurance;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class InsuranceLogoService
{
    public const DISK = 'public';

    public const DIRECTORY = 'images/insurances';

    private const MAX_SIZE = 2 * 1024 * 1024;

    private const MAX_PIXELS = 25000000;

    public function store(UploadedFile $file): string
    {
        [$imageType, $extension] = $this->validate($file);
        $contents = $this->reencode($file, $imageType);

        if (strlen($contents) > self::MAX_SIZE) {
            throw ValidationException::withMessages([
                'image' => 'The processed logo exceeds the maximum size of 2 MB.',
            ]);
        }

        $path = self::DIRECTORY . '/' . Str::uuid() . '.' . $extension;
        $disk = Storage::disk(self::DISK);

        if (! $disk->put($path, $contents)) {
            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('Unable to clean up a failed insurance logo upload.');
            }

            throw new RuntimeException('Unable to store the insurance logo.');
        }

        return $path;
    }

    public function deleteIfUnused(?string $path): void
    {
        $managedPath = $this->managedStoragePath($path);

        if ($managedPath === null || Insurance::withTrashed()->where('image', $path)->exists()) {
            return;
        }

        $disk = Storage::disk(self::DISK);

        if ($disk->exists($managedPath) && ! $disk->delete($managedPath)) {
            throw new RuntimeException('Unable to remove the unused insurance logo.');
        }
    }

    private function validate(UploadedFile $file): array
    {
        $invalid = static fn () => ValidationException::withMessages([
            'image' => 'The logo must be a PNG, JPEG, or WebP image no larger than 2 MB.',
        ]);

        $realPath = $file->getRealPath();

        if (! $file->isValid() || $file->getSize() > self::MAX_SIZE || ! is_string($realPath)) {
            throw $invalid();
        }

        $image = @getimagesize($realPath);

        if ($image === false || ($image[0] * $image[1]) > self::MAX_PIXELS) {
            throw $invalid();
        }

        $types = [
            IMAGETYPE_JPEG => ['image/jpeg', 'jpg'],
            IMAGETYPE_PNG => ['image/png', 'png'],
            IMAGETYPE_WEBP => ['image/webp', 'webp'],
        ];
        $allowed = $types[$image[2]] ?? null;
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($realPath);

        if ($allowed === null || $mime !== $allowed[0]) {
            throw $invalid();
        }

        return [$image[2], $allowed[1]];
    }

    private function reencode(UploadedFile $file, int $imageType): string
    {
        $contents = file_get_contents($file->getRealPath());
        $image = is_string($contents) ? @imagecreatefromstring($contents) : false;

        if ($image === false) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded file is not a valid PNG, JPEG, or WebP image.',
            ]);
        }

        ob_start();

        try {
            $encoded = match ($imageType) {
                IMAGETYPE_JPEG => imagejpeg($image, null, 90),
                IMAGETYPE_PNG => imagepng($image, null, 6),
                IMAGETYPE_WEBP => imagewebp($image, null, 85),
                default => false,
            };
            $contents = ob_get_contents();
        } finally {
            ob_end_clean();
            imagedestroy($image);
        }

        if (! $encoded || ! is_string($contents) || $contents === '') {
            throw new RuntimeException('Unable to process the insurance logo.');
        }

        return $contents;
    }

    private function managedStoragePath(?string $path): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '\\') || str_contains($path, "\0")) {
            return null;
        }

        foreach ([self::DIRECTORY . '/', 'insurance-logos/'] as $prefix) {
            if (! str_starts_with($path, $prefix)) {
                continue;
            }

            $filename = substr($path, strlen($prefix));

            if (
                $filename === ''
                || basename($filename) !== $filename
                || in_array($filename, ['.', '..'], true)
                    || ! preg_match('/\A[\pL\pN _().-]+\.(?:jpe?g|png|webp)\z/ui', $filename)
            ) {
                return null;
            }

            return $path;
        }

        return null;
    }
}
