<?php

namespace App\Support;

/**
 * Trích số thứ tự từ tên file video (không extension) để gán lessons.order_number.
 * Với full S3 key, luôn tách tên file bằng {@see basenameWithoutExtensionFromStorageKey} (đoạn sau / cuối, bỏ extension).
 *
 * Little Fox / Vietnix thường dùng tiền tố dạng:
 *   lv02-062_Bird and Kip 62_....mp4  → 62
 *   lv02-001_Magic Marker 1_....mp4   → 1
 *   lv03-001.mp4 (Snow White)         → 1
 *   lv03-001_'C' words ....mp4         → 1
 *
 * Nếu không đọc được từ tên file, {@see orderNumbersForKeys} gán lần lượt số còn trống (1..N) theo thứ tự key đã sort.
 */
class LessonFilenameOrderParser
{
    /**
     * Lấy tên file (không extension) từ full object key: phần sau dấu / cuối, bỏ .mp4 (hoặc đuôi cuối cùng).
     * Ví dụ: Stories/littlefox/L2/Bird/lv02-062_x.mp4 → lv02-062_x
     */
    public static function basenameWithoutExtensionFromStorageKey(string $key): string
    {
        $key = str_replace('\\', '/', trim($key));
        if ($key === '') {
            return '';
        }

        $lastSlash = strrpos($key, '/');
        $segment = $lastSlash === false ? $key : substr($key, $lastSlash + 1);
        $name = pathinfo($segment, PATHINFO_FILENAME);

        return is_string($name) ? $name : '';
    }

    /**
     * Đọc order từ full key (tự tách tên file như {@see basenameWithoutExtensionFromStorageKey}).
     */
    public static function tryParseFromStorageKey(string $key): ?int
    {
        return self::tryParseFromBasename(self::basenameWithoutExtensionFromStorageKey($key));
    }

    /**
     * Thử đọc số từ basename (đã bỏ path và extension); null nếu không nhận diện được.
     */
    public static function tryParseFromBasename(string $basenameWithoutExtension): ?int
    {
        $s = trim($basenameWithoutExtension);
        if ($s === '') {
            return null;
        }

        // Chuẩn Little Fox: lv02-062_, lv03-001_, lv05-013_ — phần sau "lv" + level + "-" là số thứ tự (001→1, 062→62).
        if (preg_match('/^lv\d+\s*-\s*(\d+)/i', $s, $m)) {
            return (int) $m[1];
        }

        // Biến thể hiếm: lv02_062_...
        if (preg_match('/^lv\d+_(\d+)/i', $s, $m)) {
            return (int) $m[1];
        }

        // Không có dạng lv… — thử số đầu dòng rồi gạch (vd. 001_title — ít gặp).
        if (! preg_match('/^lv\d/i', $s) && preg_match('/^(\d{2,})_/u', $s, $m)) {
            return (int) $m[1];
        }

        // Không có lv: số 2 chữ số trở lên trước _ (vd. ... 12_Title) — chỉ khi chưa match ở trên.
        if (! preg_match('/^lv\d/i', $s) && preg_match('/[ _](\d{2,})(?:_|$|\s-)/u', $s, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    /**
     * @param  list<string>  $sortedKeys  Danh sách object key đã sort (vd. SORT_NATURAL)
     * @return array<string, int> key => order_number (luôn >= 1)
     */
    public static function orderNumbersForKeys(array $sortedKeys): array
    {
        $parsed = [];
        foreach ($sortedKeys as $key) {
            $parsed[$key] = self::tryParseFromStorageKey($key);
        }

        $used = [];
        $out = [];

        foreach ($sortedKeys as $key) {
            $n = $parsed[$key];
            if ($n !== null) {
                while (isset($used[$n])) {
                    $n++;
                }
                $out[$key] = $n;
                $used[$n] = true;
            } else {
                $out[$key] = null;
            }
        }

        $candidate = 1;
        foreach ($sortedKeys as $key) {
            if ($out[$key] !== null) {
                continue;
            }
            while (isset($used[$candidate])) {
                $candidate++;
            }
            $out[$key] = $candidate;
            $used[$candidate] = true;
        }

        return $out;
    }
}
