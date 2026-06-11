<?php

namespace App\Support;

class VietnixLittlefoxStories
{
    /** @var list<string> */
    public const LEVELS = ['L1', 'L2', 'L3', 'L4', 'L5'];

    /** @var list<string> */
    public const VIDEO_EXTENSIONS = ['mp4', 'webm', 'mov', 'mkv', 'm4v', 'avi'];

    public static function normalizeBasePrefix(string $basePrefix): string
    {
        return trim($basePrefix, '/');
    }

    /**
     * @return array{0: string, 1: string}|null [level L1..L5, tên folder khóa học]
     */
    public static function parseStoriesKey(string $key, string $basePrefix): ?array
    {
        $base = $basePrefix === '' ? '' : $basePrefix.'/';
        if ($base !== '' && ! str_starts_with($key, $base)) {
            return null;
        }

        $relative = $base === '' ? $key : substr($key, strlen($base));
        $parts = array_values(array_filter(explode('/', $relative), fn ($p) => $p !== ''));
        if (count($parts) < 3) {
            return null;
        }

        $level = $parts[0];
        if (! in_array($level, self::LEVELS, true)) {
            return null;
        }

        $course = $parts[1];

        return [$level, $course];
    }

    public static function isVideoObjectKey(string $key): bool
    {
        $ext = strtolower((string) pathinfo($key, PATHINFO_EXTENSION));

        return $ext !== '' && in_array($ext, self::VIDEO_EXTENSIONS, true);
    }

    public static function isMp4ObjectKey(string $key): bool
    {
        return strtolower((string) pathinfo($key, PATHINFO_EXTENSION)) === 'mp4';
    }

    /**
     * L1 → 1 … L5 → 5
     */
    public static function levelFolderToNumber(string $levelFolder): ?int
    {
        if (! preg_match('/^L([1-5])$/', $levelFolder, $m)) {
            return null;
        }

        return (int) $m[1];
    }

    public static function levelNumberToTagName(int $n): string
    {
        return 'Level '.$n;
    }

    public static function levelNumberToTagSlug(int $n): string
    {
        return 'level-'.$n;
    }
}
