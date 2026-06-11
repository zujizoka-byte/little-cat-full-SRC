<?php

namespace App\Helpers;

/**
 * Google Drive → URL dùng cho thẻ HTML video (src).
 *
 * Link dạng xem (…/file/d/…/view) không phải URL phát trực tiếp. Các cách phổ biến:
 * - uc:  https://drive.google.com/uc?export=download&id=FILE_ID
 * - usercontent: https://drive.usercontent.google.com/download?id=FILE_ID&export=download
 *
 * File lớn có thể bị trang “virus scan” hoặc CORS; khi đó dùng Drive API hoặc host trên S3/CDN.
 */
class GoogleDriveHelper
{
    /**
     * Trích file ID từ URL Drive hoặc chuỗi dạng gdrive:FILE_ID.
     * Không nhận diện link chỉ tới folder (/folders/).
     */
    public static function parseFileId(string $urlOrId): ?string
    {
        $s = trim($urlOrId);
        if ($s === '') {
            return null;
        }

        if (str_starts_with(strtolower($s), 'gdrive:')) {
            $id = trim(substr($s, strlen('gdrive:')));

            return self::looksLikeDriveFileId($id) ? $id : null;
        }

        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#', $s, $m)) {
            return $m[1];
        }

        if (preg_match('#drive\.google\.com/file/u/\d+/d/([a-zA-Z0-9_-]+)#', $s, $m)) {
            return $m[1];
        }

        if (preg_match('#drive\.google\.com/open\?[^#]*id=([a-zA-Z0-9_-]+)#', $s, $m)) {
            return $m[1];
        }

        if (preg_match('#[?&]id=([a-zA-Z0-9_-]+)#', $s, $m)) {
            if (str_contains($s, 'drive.google.com') || str_contains($s, 'drive.usercontent.google.com')) {
                return $m[1];
            }
        }

        return null;
    }

    /**
     * Link xem file trên Drive (chuẩn chia sẻ, lưu DB / hiển thị).
     * Ví dụ: https://drive.google.com/file/d/FILE_ID/view?usp=drive_link
     */
    public static function toFileViewUrl(string $fileId): string
    {
        return 'https://drive.google.com/file/d/'.rawurlencode($fileId).'/view?usp=drive_link';
    }

    /**
     * URL thường dùng cho thuộc tính src của thẻ video (file công khai / đã share cho trình duyệt).
     */
    public static function toUcVideoUrl(string $fileId): string
    {
        return 'https://drive.google.com/uc?export=download&id='.rawurlencode($fileId);
    }

    /**
     * Biến thể subdomain usercontent (đôi khi phát ổn định hơn uc).
     */
    public static function toUsercontentVideoUrl(string $fileId): string
    {
        return 'https://drive.usercontent.google.com/download?id='.rawurlencode($fileId).'&export=download';
    }

    /**
     * URL phát video theo cấu hình (uc | usercontent).
     */
    public static function toHtmlVideoSrcUrl(string $fileId): string
    {
        $style = (string) config('google.drive.video_direct_url_style', 'uc');

        return $style === 'usercontent'
            ? self::toUsercontentVideoUrl($fileId)
            : self::toUcVideoUrl($fileId);
    }

    private static function looksLikeDriveFileId(string $id): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9_-]{20,}$/', $id);
    }
}
