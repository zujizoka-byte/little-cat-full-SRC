<?php

namespace App\Support\Filesystem;

use Illuminate\Support\Facades\Storage;

/**
 * Chuẩn hóa URL public (tránh https://host//bucket//key do nối chuỗi).
 */
final class PublicAssetUrl
{
    public static function forDisk(string $diskName, string $path): string
    {
        $normalizedKey = preg_replace('#/+#', '/', trim(str_replace('\\', '/', $path), '/'));

        return self::normalizeUrl(Storage::disk($diskName)->url($normalizedKey));
    }

    public static function normalizeUrl(string $url): string
    {
        $parts = parse_url($url);
        if ($parts === false || ! isset($parts['scheme'], $parts['host'])) {
            return preg_replace('#([^:])//+#', '$1/', $url);
        }

        $scheme = $parts['scheme'].'://';
        $auth = '';
        if (isset($parts['user'])) {
            $auth = $parts['user'];
            if (isset($parts['pass'])) {
                $auth .= ':'.$parts['pass'];
            }
            $auth .= '@';
        }
        $host = $parts['host'];
        $port = isset($parts['port']) ? ':'.$parts['port'] : '';

        $path = '';
        if (isset($parts['path'])) {
            $path = '/'.preg_replace('#/+#', '/', trim($parts['path'], '/'));
        }

        $query = isset($parts['query']) ? '?'.$parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

        return $scheme.$auth.$host.$port.$path.$query.$fragment;
    }
}
