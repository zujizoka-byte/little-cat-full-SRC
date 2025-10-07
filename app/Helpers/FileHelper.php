<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FileHelper
{
    /**
     * Check if content is base64 image data
     */
    public static function isBase64Image($content): bool
    {
        if (empty($content)) {
            return false;
        }

        // Check if it starts with data:image/
        return strpos($content, 'data:image/') === 0;
    }

    /**
     * Save base64 image to storage and return path
     */
    public static function saveBase64Image($base64Data, $entityId, $type = 'question', $optionIndex = null): string
    {
        // Validate base64 format
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            throw new \Exception('Định dạng base64 không hợp lệ');
        }

        $imageType = $matches[1];
        $allowedTypes = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];

        if (!in_array($imageType, $allowedTypes)) {
            throw new \Exception('Định dạng ảnh không được hỗ trợ: ' . $imageType);
        }

        // Extract image data
        $imageData = explode(',', $base64Data);
        if (count($imageData) !== 2) {
            throw new \Exception('Dữ liệu base64 không hợp lệ');
        }

        // Decode base64 data
        $imageContent = base64_decode($imageData[1]);
        if ($imageContent === false) {
            throw new \Exception('Không thể giải mã dữ liệu base64');
        }

        // Check file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if (strlen($imageContent) > $maxSize) {
            throw new \Exception('Kích thước file quá lớn (tối đa 5MB)');
        }

        // Generate unique filename based on type
        $path = self::generateImagePath($entityId, $type, $optionIndex, $imageType);

        // Save to storage
        $saved = Storage::disk('public')->put($path, $imageContent);

        if (!$saved) {
            throw new \Exception('Không thể lưu file vào storage');
        }

        Log::info("Image saved successfully: {$path}");
        return $path;
    }

    /**
     * Generate image path based on entity type
     */
    private static function generateImagePath($entityId, $type, $optionIndex, $imageType): string
    {
        $timestamp = microtime(true);

        switch ($type) {
            case 'question':
                $filename = "question_{$entityId}_{$timestamp}.{$imageType}";
                return "questions/{$filename}";

            case 'option':
                $filename = "question_{$entityId}_option_{$optionIndex}_{$timestamp}.{$imageType}";
                return "question_options/{$filename}";

            case 'quiz':
                $filename = "quiz_{$entityId}_{$timestamp}.{$imageType}";
                return "quizzes/{$filename}";

            case 'user':
                $filename = "user_{$entityId}_{$timestamp}.{$imageType}";
                return "users/{$filename}";

            default:
                $filename = "{$type}_{$entityId}_{$timestamp}.{$imageType}";
                return "uploads/{$filename}";
        }
    }

    /**
     * Delete file from storage
     */
    public static function deleteFile($path): bool
    {
        if (empty($path)) {
            return true;
        }

        if (Storage::disk('public')->exists($path)) {
            $deleted = Storage::disk('public')->delete($path);
            if ($deleted) {
                Log::info("File deleted successfully: {$path}");
            }
            return $deleted;
        }

        return true; // File doesn't exist, consider it deleted
    }

    /**
     * Get file URL from storage path
     */
    public static function getFileUrl($path): ?string
    {
        if (empty($path)) {
            return null;
        }

        return asset('storage/' . $path);
    }

    /**
     * Check if file exists in storage
     */
    public static function fileExists($path): bool
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk('public')->exists($path);
    }

    /**
     * Get file size from storage
     */
    public static function getFileSize($path): int
    {
        if (empty($path) || !self::fileExists($path)) {
            return 0;
        }

        return Storage::disk('public')->size($path);
    }

    /**
     * Validate image file type
     */
    public static function validateImageType($imageType): bool
    {
        $allowedTypes = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];
        return in_array($imageType, $allowedTypes);
    }

    /**
     * Get allowed image types
     */
    public static function getAllowedImageTypes(): array
    {
        return ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];
    }

    /**
     * Get maximum file size in bytes
     */
    public static function getMaxFileSize(): int
    {
        return 5 * 1024 * 1024; // 5MB
    }

    /**
     * Format file size for display
     */
    public static function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
