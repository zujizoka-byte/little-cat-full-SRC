<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageWebpConverter
{
    private ImageManager $manager;

    public function __construct(?ImageManager $manager = null)
    {
        $this->manager = $manager ?? new ImageManager(new Driver());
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
            $this->manager->read($file->getRealPath())->toWebp(quality: 85)->toString()
        );
    }

    /**
     * @return array{content: string, extension: string, mime_type: string}
     */
    public function fromBinary(string $binary): array
    {
        return $this->toWebpPayload(
            $this->manager->read($binary)->toWebp(quality: 85)->toString()
        );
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

        return $this->toWebpPayload(
            $this->manager->read($binary)->toWebp(quality: 85)->toString()
        );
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
}
