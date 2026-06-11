<?php

namespace App\Services\Stories;

use App\Services\ImageWebpConverter;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CourseImageService
{
    public function __construct(
        private readonly ImageWebpConverter $webpConverter,
    ) {}

    public function canConvertToWebp(?string $imagePath): bool
    {
        if ($imagePath === null || $imagePath === '') {
            return false;
        }

        if (
            str_starts_with($imagePath, 'http://')
            || str_starts_with($imagePath, 'https://')
        ) {
            return false;
        }

        if ($imagePath === 'courses/placeholder.png') {
            return false;
        }

        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        if (in_array($extension, ['svg', 'webp'], true)) {
            return false;
        }

        try {
            $binary = $this->readImageBinary($imagePath);
        } catch (RuntimeException) {
            return false;
        }

        return ! $this->isWebpContent($binary);
    }

    public function convertToWebpInPlace(string $imagePath): void
    {
        if (! $this->canConvertToWebp($imagePath)) {
            throw new \InvalidArgumentException('Ảnh hiện tại không thể convert sang WebP.');
        }

        $disk = $this->diskForPath($imagePath);
        $binary = $this->readImageBinary($imagePath);

        try {
            $webp = $this->webpConverter->fromBinary($binary);
        } catch (\Throwable $e) {
            throw new RuntimeException(
                'Không encode được WebP: '.$e->getMessage(),
                previous: $e
            );
        }

        $written = $disk->put($imagePath, $webp['content'], 'public');
        if ($written === false) {
            throw new RuntimeException('Không ghi được file ảnh lên storage (S3/local).');
        }
    }

    private function readImageBinary(string $imagePath): string
    {
        $disk = $this->diskForPath($imagePath);

        if (! $disk->exists($imagePath)) {
            throw new RuntimeException("Không tìm thấy file ảnh: {$imagePath}");
        }

        $binary = $disk->get($imagePath);
        if (! is_string($binary) || $binary === '') {
            throw new RuntimeException("Không đọc được nội dung file ảnh: {$imagePath}");
        }

        return $binary;
    }

    private function diskForPath(string $imagePath): Filesystem
    {
        if (str_starts_with($imagePath, 'Stories/')) {
            if (
                app()->environment('local')
                && Storage::disk('public')->exists($imagePath)
            ) {
                return Storage::disk('public');
            }

            return Storage::disk('vietnix');
        }

        return Storage::disk('public');
    }

    private function isWebpContent(string $binary): bool
    {
        return strlen($binary) >= 12
            && substr($binary, 0, 4) === 'RIFF'
            && substr($binary, 8, 4) === 'WEBP';
    }
}
