<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class InsuranceLogoResolver
{
    private const FALLBACK = 'style_files/shared/images_default/default.jpg';

    public function url(?string $path): string
    {
        $storagePath = $this->storagePath($path);

        if ($storagePath !== null && Storage::disk(InsuranceLogoService::DISK)->exists($storagePath)) {
            return Storage::disk(InsuranceLogoService::DISK)->url($storagePath);
        }

        $publicPath = $this->publicAssetPath($path);

        if ($publicPath !== null) {
            return asset($publicPath);
        }

        return $this->fallbackUrl();
    }

    public function fallbackUrl(): string
    {
        return asset(self::FALLBACK);
    }

    public function filamentFileMetadata(
        string $path,
        string|array|null $storedFileNames = null,
    ): array {
        $localPath = $this->localPath($path);
        $name = is_array($storedFileNames)
            ? ($storedFileNames[$path] ?? basename($path))
            : ($storedFileNames ?? basename($path));

        return [
            'name' => $name,
            'size' => $localPath === null ? 0 : (int) filesize($localPath),
            'type' => $localPath === null ? null : (new \finfo(FILEINFO_MIME_TYPE))->file($localPath),
            'url' => $this->url($path),
        ];
    }

    private function storagePath(?string $path): ?string
    {
        if (! $this->isSafeRelativePath($path)) {
            return null;
        }

        if (str_starts_with($path, 'storage/images/insurances/')) {
            $path = substr($path, strlen('storage/'));
        }

        foreach (['images/insurances/', 'insurance-logos/'] as $prefix) {
            if (str_starts_with($path, $prefix) && $this->isSafeImageFilename(substr($path, strlen($prefix)))) {
                return $path;
            }
        }

        return null;
    }

    private function publicAssetPath(?string $path): ?string
    {
        if (! $this->isSafeRelativePath($path)) {
            return null;
        }

        foreach ([
            'build/assets/svg/' => ['svg'],
            'style_files/frontend/img/partner/' => ['svg', 'png', 'jpg', 'jpeg', 'webp'],
        ] as $prefix => $extensions) {
            if (! str_starts_with($path, $prefix)) {
                continue;
            }

            $filename = substr($path, strlen($prefix));

            if (! $this->isSafeImageFilename($filename, $extensions)) {
                return null;
            }

            $root = realpath(public_path(rtrim($prefix, '/')));
            $file = realpath(public_path($path));

            if (
                $root !== false
                && $file !== false
                && is_file($file)
                && str_starts_with($file, $root . DIRECTORY_SEPARATOR)
            ) {
                return $path;
            }
        }

        return null;
    }

    private function localPath(string $path): ?string
    {
        $storagePath = $this->storagePath($path);

        if ($storagePath !== null && Storage::disk(InsuranceLogoService::DISK)->exists($storagePath)) {
            return Storage::disk(InsuranceLogoService::DISK)->path($storagePath);
        }

        $publicPath = $this->publicAssetPath($path);

        return $publicPath === null ? null : public_path($publicPath);
    }

    private function isSafeRelativePath(?string $path): bool
    {
        if (
            ! is_string($path)
            || $path === ''
            || str_starts_with($path, '/')
            || str_contains($path, '\\')
            || str_contains($path, "\0")
            || str_contains($path, '%')
            || str_contains($path, '?')
            || str_contains($path, '#')
            || preg_match('/\A[a-z][a-z0-9+.-]*:/i', $path)
        ) {
            return false;
        }

        return ! in_array('..', explode('/', $path), true)
            && ! in_array('.', explode('/', $path), true);
    }

    private function isSafeImageFilename(string $filename, array $extensions = ['jpg', 'jpeg', 'png', 'webp']): bool
    {
        if ($filename === '' || basename($filename) !== $filename) {
            return false;
        }

        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return in_array($extension, $extensions, true)
            && preg_match('/\A[\pL\pN _().-]+\z/u', pathinfo($filename, PATHINFO_FILENAME)) === 1;
    }
}
