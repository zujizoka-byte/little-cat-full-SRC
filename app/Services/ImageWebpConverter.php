<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

class ImageWebpConverter
{
    private ?ImageManager $manager = null;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager;
    }

    /**
     * @return array{content: string, extension: string, mime_type: string}
     */
    public function fromUploadedFile(UploadedFile $file): array
    {
        if ($this->isSvgUpload($file)) {
            return [
                'content' => (string) file_get_contents($file->getRealPath()),
                'extension' => 'svg',
                'mime_type' => 'image/svg+xml',
            ];
        }

        return $this->toWebpPayload(
            $this->imageManager()->read($file->getRealPath())->toWebp(quality: 85)->toString()
        );
    }

    /**
     * @return array{content: string, extension: string, mime_type: string}
     */
    public function fromBinary(string $binary): array
    {
        if ($binary === '') {
            throw new RuntimeException('Dữ liệu ảnh rỗng.');
        }

        if ($this->isWebpBinary($binary)) {
            return $this->toWebpPayload($binary);
        }

        $tmpPath = $this->writeTempImage($binary);

        try {
            return $this->toWebpPayload(
                $this->imageManager()->read($tmpPath)->toWebp(quality: 85)->toString()
            );
        } finally {
            @unlink($tmpPath);
        }
    }

    /**
     * @return array{content: string, extension: string, mime_type: string}
     */
    public function fromBase64DataUri(string $dataUri): array
    {
        if (! preg_match('/^data:image\/([\w.+-]+);base64,/', $dataUri, $matches)) {
            throw new \InvalidArgumentException('Định dạng base64 không hợp lệ');
        }

        $imageType = strtolower($matches[1]);
        $allowedTypes = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg', 'svg+xml'];

        if (! in_array($imageType, $allowedTypes, true)) {
            throw new \InvalidArgumentException('Định dạng ảnh không được hỗ trợ: '.$imageType);
        }

        $parts = explode(',', $dataUri, 2);
        if (count($parts) !== 2) {
            throw new \InvalidArgumentException('Dữ liệu base64 không hợp lệ');
        }

        $binary = base64_decode($parts[1], true);
        if ($binary === false) {
            throw new \InvalidArgumentException('Không thể giải mã dữ liệu base64');
        }

        if (in_array($imageType, ['svg', 'svg+xml'], true)) {
            return [
                'content' => $binary,
                'extension' => 'svg',
                'mime_type' => 'image/svg+xml',
            ];
        }

        if ($imageType === 'webp') {
            return $this->toWebpPayload($binary);
        }

        return $this->fromBinary($binary);
    }

    public function isSvgUpload(UploadedFile $file): bool
    {
        $mime = (string) $file->getMimeType();
        $ext = strtolower((string) $file->getClientOriginalExtension());

        return in_array($mime, ['image/svg+xml', 'image/svg', 'text/plain'], true)
            && $ext === 'svg';
    }

    /**
     * @return array{content: string, extension: string, mime_type: string}
     */
    private function toWebpPayload(string $webpBinary): array
    {
        return [
            'content' => $webpBinary,
            'extension' => 'webp',
            'mime_type' => 'image/webp',
        ];
    }

    private function imageManager(): ImageManager
    {
        if ($this->manager !== null) {
            return $this->manager;
        }

        if (! function_exists('imagewebp')) {
            throw new RuntimeException('PHP GD chưa bật hỗ trợ WebP (imagewebp).');
        }

        return $this->manager = new ImageManager(new Driver());
    }

    private function isWebpBinary(string $binary): bool
    {
        return strlen($binary) >= 12
            && substr($binary, 0, 4) === 'RIFF'
            && substr($binary, 8, 4) === 'WEBP';
    }

    private function writeTempImage(string $binary): string
    {
        $extension = $this->guessExtension($binary);
        $tmpPath = tempnam(sys_get_temp_dir(), 'course_img_');

        if ($tmpPath === false) {
            throw new RuntimeException('Không tạo được file tạm để convert ảnh.');
        }

        $pathWithExt = $tmpPath.'.'.$extension;
        @unlink($tmpPath);

        if (file_put_contents($pathWithExt, $binary) === false) {
            throw new RuntimeException('Không ghi được file tạm để convert ảnh.');
        }

        return $pathWithExt;
    }

    private function guessExtension(string $binary): string
    {
        if (str_starts_with($binary, "\xFF\xD8\xFF")) {
            return 'jpg';
        }

        if (str_starts_with($binary, "\x89PNG\r\n\x1a\n")) {
            return 'png';
        }

        if (str_starts_with($binary, 'GIF87a') || str_starts_with($binary, 'GIF89a')) {
            return 'gif';
        }

        if ($this->isWebpBinary($binary)) {
            return 'webp';
        }

        throw new RuntimeException('Định dạng ảnh không được hỗ trợ (chỉ JPG/PNG/GIF/WebP).');
    }
}
