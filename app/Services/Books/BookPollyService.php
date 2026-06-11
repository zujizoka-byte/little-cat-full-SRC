<?php

namespace App\Services\Books;

use App\Models\Book;
use App\Models\BookLine;
use Aws\Polly\PollyClient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * AWS Polly — tối ưu cho sách phonics trẻ em 3–8 tuổi.
 *
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * VẤN ĐỀ PHONICS cần giải quyết
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 *
 * ① Ending sound bị nuốt
 *    "cat sat on the mat" → trẻ chỉ nghe "ca sa on the ma"
 *    Fix: thêm <break time="75ms"/> sau MỖI từ → âm cuối (/t/ /t/ /n/ /t/)
 *    có đủ thời gian vang ra trước khi từ tiếp theo bắt đầu.
 *
 * ② Tốc độ đọc nhanh → trẻ không theo kịp
 *    Fix: rate="82%" — chậm hơn mặc định 18%, vẫn tự nhiên.
 *
 * ③ Giọng khô, robot → trẻ mất hứng
 *    Fix: chọn voice Joanna (neural) — phát âm sạch, ấm, thân thiện.
 *    (Neural engine không hỗ trợ pitch/volume SSML — dùng đúng voice thay thế.)
 *
 * ④ Dấu câu không rõ
 *    Fix: break 350ms sau , ; :  |  600ms sau . ! ?
 *
 * ⑤ Âm lượng Polly nhỏ (~-24 LUFS) → nghe nhỏ trên tablet/điện thoại trẻ em
 *    Fix: FFmpeg loudnorm → normalize lên -12 LUFS (+12 dB, to ~2-3x).
 *    Dùng EBU R128 standard: nhất quán, không clipping, tự nhiên.
 *
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * VOICE: Joanna (neural, en-US)
 *   → Phát âm sạch, rõ nhất trong dòng neural voices AM-EN của Polly.
 *   → Được dùng rộng rãi nhất cho educational TTS.
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 */
class BookPollyService
{
    // ── Voice ─────────────────────────────────────────────────────────────────

    /** Neural, AM-EN, rõ ràng, phù hợp educational content */
    private const VOICE_ID = 'Joanna';
    private const ENGINE   = 'neural';
    private const LANG     = 'en-US';

    // ── SSML prosody ──────────────────────────────────────────────────────────
    //
    // ⚠️  AWS Polly neural engine chỉ hỗ trợ <prosody rate> trong SSML.
    //     pitch và volume KHÔNG được hỗ trợ với neural → InvalidSsmlException.
    //     Xem: https://docs.aws.amazon.com/polly/latest/dg/supportedtags.html

    /** 82% = chậm hơn mặc định 18% — trẻ 3-8 tuổi theo kịp */
    private const RATE = '82%';

    // ── Inter-word breaks (micro-pauses) ──────────────────────────────────────

    /**
     * 75ms sau mỗi từ thường.
     * Đây là kỹ thuật cốt lõi để ending consonant vang ra:
     *   "cat<75ms>sat<75ms>" → tai nghe đủ /t/ ở "cat" trước khi "sat" bắt đầu.
     */
    private const BREAK_WORD = '75ms';

    /** 350ms sau dấu , ; : — nhấn nhá cụm từ */
    private const BREAK_CLAUSE = '350ms';

    /** 600ms sau dấu . ! ? — câu mới, trẻ có thời gian xử lý */
    private const BREAK_SENTENCE = '600ms';

    // ── FFmpeg loudness normalization ─────────────────────────────────────────
    //
    // Polly neural output thường khoảng -24 LUFS (khá nhỏ).
    // EBU R128 loudnorm đưa lên -12 LUFS → to hơn ~2-3x, rõ hơn hẳn trên
    // tablet/điện thoại của trẻ mà không bị distort hay clipping.
    //
    // I   = Integrated loudness target (LUFS)  — càng lớn càng to; -12 là mức thoải mái
    // LRA = Loudness Range (LU)                — 5 = ít biến động, giọng đều
    // TP  = True Peak ceiling (dBTP)           — -1.5 = buffer an toàn, không clip

    private const FFMPEG_BIN       = 'ffmpeg';
    private const LOUDNORM_TARGET  = '-12';   // LUFS — mức to rõ cho thiết bị trẻ em
    private const LOUDNORM_LRA     = '5';     // Loudness range ổn định
    private const LOUDNORM_TP      = '-1.5';  // True peak — tránh clipping

    // ── Constructor ───────────────────────────────────────────────────────────

    public function __construct(private readonly PollyClient $client)
    {
    }

    /**
     * Factory helper — khởi tạo PollyClient từ config.
     */
    public static function make(): static
    {
        $client = new PollyClient([
            'version'     => 'latest',
            'region'      => config('services.polly.region', 'us-east-1'),
            'credentials' => [
                'key'    => config('services.polly.key'),
                'secret' => config('services.polly.secret'),
            ],
        ]);

        return new static($client);
    }

    // ── Public API ────────────────────────────────────────────────────────────

    /**
     * Pipeline đầy đủ: text → SSML → MP3 + speechmarks → upload S3 → lưu DB.
     *
     * @return array{audio_url: string, speechmarks: array}
     */
    public function generateForLine(BookLine $line, Book $book): array
    {
        $ssml = $this->buildSsml($line->text);

        $mp3Content  = $this->amplifyMp3($this->synthesizeMp3($ssml));
        $speechmarks = $this->synthesizeSpeechmarks($ssml);

        $folder   = config('app.env') === 'local' ? 'local_books' : 'books';
        $audioUrl = $this->uploadMp3($mp3Content, Str::slug(substr($line->text, 0, 50)), $folder);

        $line->update([
            'audio_path'  => $audioUrl,
            'speechmarks' => $speechmarks,
        ]);

        return [
            'audio_url'   => $audioUrl,
            'speechmarks' => $speechmarks,
        ];
    }

    /**
     * Xây SSML từ plain text với các kỹ thuật phonics tối ưu.
     *
     * Ví dụ input:  "The cat sat on the mat."
     * Output SSML:
     *   <speak><prosody rate="82%">
     *     The<break time="75ms"/> cat<break time="75ms"/> sat<break time="75ms"/>
     *     on<break time="75ms"/> the<break time="75ms"/> mat.<break time="600ms"/>
     *   </prosody></speak>
     *
     * Note: Neural engine chỉ cho phép "rate" trong <prosody>.
     * pitch và volume không được hỗ trợ → dùng voice Joanna vốn đã ấm/rõ.
     */
    public function buildSsml(string $text): string
    {
        $tokens = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $parts = [];
        foreach ($tokens as $token) {
            $safe  = htmlspecialchars($token, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $break = $this->breakAfter($token);
            $parts[] = "{$safe}<break time=\"{$break}\"/>";
        }

        $body = implode(' ', $parts);
        $rate = self::RATE;

        // Neural engine chỉ hỗ trợ "rate" trong <prosody> — pitch/volume sẽ gây InvalidSsmlException.
        return "<speak><prosody rate=\"{$rate}\">{$body}</prosody></speak>";
    }

    /**
     * Trả về các tham số tuning hiện tại (để debug / log).
     */
    public function tuning(): array
    {
        return [
            'voice_id'       => self::VOICE_ID,
            'engine'         => self::ENGINE,
            'rate'           => self::RATE,
            'break_word'     => self::BREAK_WORD,
            'break_clause'   => self::BREAK_CLAUSE,
            'break_sentence' => self::BREAK_SENTENCE,
        ];
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Quyết định break duration dựa trên ký tự cuối của token.
     */
    private function breakAfter(string $token): string
    {
        if (preg_match('/[.!?]+$/u', $token)) {
            return self::BREAK_SENTENCE;
        }

        if (preg_match('/[,;:]+$/u', $token)) {
            return self::BREAK_CLAUSE;
        }

        return self::BREAK_WORD;
    }

    /**
     * Gọi Polly → trả về nội dung MP3 binary.
     */
    private function synthesizeMp3(string $ssml): string
    {
        $result = $this->client->synthesizeSpeech([
            'TextType'     => 'ssml',
            'Text'         => $ssml,
            'OutputFormat' => 'mp3',
            'VoiceId'      => self::VOICE_ID,
            'Engine'       => self::ENGINE,
            'LanguageCode' => self::LANG,
        ]);

        return $result->get('AudioStream')->getContents();
    }

    /**
     * Gọi Polly → trả về mảng speechmarks (word + sentence level).
     *
     * Polly trả JSONL (1 JSON object / dòng) → parse thành array.
     * Thời gian trong speechmarks đã tính cả break duration → sync chính xác
     * với file MP3.
     */
    private function synthesizeSpeechmarks(string $ssml): array
    {
        $result = $this->client->synthesizeSpeech([
            'TextType'        => 'ssml',
            'Text'            => $ssml,
            'OutputFormat'    => 'json',
            'SpeechMarkTypes' => ['word', 'sentence'],
            'VoiceId'         => self::VOICE_ID,
            'Engine'          => self::ENGINE,
            'LanguageCode'    => self::LANG,
        ]);

        $jsonl = $result->get('AudioStream')->getContents();

        return collect(explode("\n", trim($jsonl)))
            ->filter()
            ->map(fn (string $row) => json_decode($row, true))
            ->filter()
            ->values()
            ->toArray();
    }

    /**
     * Normalize âm lượng MP3 bằng FFmpeg EBU R128 loudnorm.
     *
     * Polly neural output ~-24 LUFS → after loudnorm → -12 LUFS (+12 dB).
     * Nếu FFmpeg không có hoặc lỗi → trả về content gốc (graceful fallback).
     */
    private function amplifyMp3(string $content): string
    {
        $tmpIn  = tempnam(sys_get_temp_dir(), 'polly_in_')  . '.mp3';
        $tmpOut = tempnam(sys_get_temp_dir(), 'polly_out_') . '.mp3';

        try {
            file_put_contents($tmpIn, $content);

            $filter = sprintf(
                'loudnorm=I=%s:LRA=%s:TP=%s',
                self::LOUDNORM_TARGET,
                self::LOUDNORM_LRA,
                self::LOUDNORM_TP
            );

            // -y       : overwrite output without asking
            // -loglevel quiet : suppress FFmpeg console output
            $cmd = sprintf(
                '%s -y -loglevel quiet -i %s -filter:a %s -codec:a libmp3lame -q:a 2 %s',
                escapeshellcmd(self::FFMPEG_BIN),
                escapeshellarg($tmpIn),
                escapeshellarg($filter),
                escapeshellarg($tmpOut)
            );

            exec($cmd, $output, $exitCode);

            if ($exitCode === 0 && is_file($tmpOut) && filesize($tmpOut) > 0) {
                return file_get_contents($tmpOut);
            }

            // Fallback: trả về MP3 gốc nếu FFmpeg thất bại
            logger()->warning('BookPollyService: FFmpeg amplify failed', [
                'exit_code' => $exitCode,
                'cmd'       => $cmd,
            ]);

            return $content;
        } finally {
            @unlink($tmpIn);
            @unlink($tmpOut);
        }
    }

    /**
     * Upload MP3 lên S3 và trả về public URL.
     */
    private function uploadMp3(string $content, string $slug, string $folder): string
    {
        $path = "{$folder}/{$slug}_" . Str::random(8) . '.mp3';

        Storage::disk('vietnix')->put($path, $content, 'public');

        return Storage::disk('vietnix')->url($path);
    }
}
