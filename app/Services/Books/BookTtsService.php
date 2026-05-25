<?php

namespace App\Services\Books;

use App\Models\Book;
use App\Models\BookLine;
use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Google Cloud TTS v1 — tối ưu cho sách phonics trẻ em 3–8 tuổi.
 *
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * FLOW
 *
 *   Text
 *    → buildSsml()         — chèn <mark name="w0"/> trước mỗi từ
 *                           — <break> sau mỗi từ để ending sound vang rõ
 *    → Google Cloud TTS    — trả về MP3 + timepoints chính xác
 *    → timepointsToSpeechmarks() — map mark → ms → speechmarks[]
 *    → Upload MP3 lên S3
 *    → Lưu DB (audio_path + speechmarks)
 *
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * TẠI SAO KHÔNG DÙNG FFMPEG / ESTIMATION?
 *
 *   ✅ Google Cloud TTS trả về MP3 thẳng  → không cần PCM → MP3 convert
 *   ✅ enableTimePointing: SSML_MARK       → timing chính xác, không ước tính
 *   ✅ volumeGainDb trong audioConfig      → tăng âm lượng native, không cần amplify
 *   ✅ speakingRate trong audioConfig      → tốc độ native, không cần atempo
 *
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * SSML example cho "Hello children welcome":
 *
 *   <speak>
 *     <mark name="w0"/>Hello<break time="75ms"/>
 *     <mark name="w1"/>children<break time="75ms"/>
 *     <mark name="w2"/>welcome<break time="600ms"/>
 *   </speak>
 *
 * Response timepoints:
 *   [{"markName":"w0","timeSeconds":0.05},
 *    {"markName":"w1","timeSeconds":0.48},
 *    {"markName":"w2","timeSeconds":1.12}]
 *
 * → Speechmarks lưu DB:
 *   [{"time":50,  "type":"word","value":"Hello",   "start":0, "end":5},
 *    {"time":480, "type":"word","value":"children","start":6, "end":14},
 *    {"time":1120,"type":"word","value":"welcome", "start":15,"end":22}]
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 */
class BookTtsService
{
    // ── Google Cloud TTS config ───────────────────────────────────────────────

    // v1beta1 — bắt buộc để dùng enableTimePointing (v1 không hỗ trợ field này)
    private const API_URL = 'https://texttospeech.googleapis.com/v1beta1/text:synthesize';

    /**
     * Voice cho nội dung giáo dục trẻ em.
     * Các lựa chọn tốt:
     *   en-US-Neural2-F  — rõ, ấm, phổ biến nhất cho giáo dục
     *   en-US-Neural2-J  — giọng trẻ em (kid-like)
     *   en-US-Journey-F  — rất tự nhiên, modern
     *   en-US-Studio-O   — premium, cực kỳ biểu cảm
     */
    private const VOICE        = 'en-US-Neural2-F';
    private const LANG         = 'en-US';

    /**
     * Tốc độ đọc (0.25–4.0, default 1.0).
     * 0.82 = chậm 18%, trẻ 3-8 tuổi theo kịp từng từ.
     */
    private const SPEAKING_RATE = 0.85;

    /**
     * Tăng âm lượng (dB). Range: -96 đến +16.
     * +6 dB ≈ 2× amplitude — to rõ hơn trên tablet/điện thoại trẻ em.
     * Cloud TTS hỗ trợ native → không cần FFmpeg.
     */
    private const VOLUME_DB = 6.0;

    /** OAuth2 scope cần thiết cho Cloud TTS */
    private const SCOPE = 'https://www.googleapis.com/auth/cloud-platform';

    // ── SSML break durations ─────────────────────────────────────────────────
    // Micro-pause giữa từ → ending consonant (/t/ /k/ /s/...) vang ra
    // trước khi từ tiếp theo bắt đầu — kỹ thuật cốt lõi cho phonics.

    private const BREAK_WORD     = '75ms';   // giữa từ thường
    private const BREAK_CLAUSE   = '350ms';  // sau , ; :
    private const BREAK_SENTENCE = '600ms';  // sau . ! ?

    // ─────────────────────────────────────────────────────────────────────────

    public function __construct()
    {
        // Không cần inject gì — credentials lấy từ config trong getAccessToken()
    }

    // ── Public API ────────────────────────────────────────────────────────────

    /**
     * Pipeline đầy đủ: text → SSML → Google TTS → MP3 + speechmarks → S3 → DB.
     *
     * @return array{audio_url: string, speechmarks: array}
     */
    public function generateForLine(BookLine $line, Book $book): array
    {
        // 1. Xây SSML với <mark> trước mỗi từ và <break> sau mỗi từ
        [$ssml, $tokens] = $this->buildSsml($line->text);

        // 2. Gọi Google Cloud TTS — nhận MP3 binary + timepoints
        [$mp3Content, $timepoints] = $this->synthesize($ssml);

        // 3. Chuyển timepoints → speechmarks (tương thích với frontend hiện tại)
        $speechmarks = $this->timepointsToSpeechmarks($timepoints, $tokens, $line->text);

        // 4. Upload MP3 lên S3
        $folder   = config('app.env') === 'local' ? 'local_books' : 'books';
        $audioUrl = $this->uploadMp3($mp3Content, Str::slug(substr($line->text, 0, 50)), $folder);

        // 5. Lưu DB
        $line->update([
            'audio_path'  => $audioUrl,
            'speechmarks' => $speechmarks,
        ]);

        return [
            'audio_url'   => $audioUrl,
            'speechmarks' => $speechmarks,
        ];
    }

    // ── Private: SSML builder ─────────────────────────────────────────────────

    /**
     * Xây SSML từ plain text.
     *
     * Mỗi từ được bao bởi:
     *   <mark name="w{i}"/>  — điểm đánh dấu để Google trả timepoint
     *   word                 — nội dung từ (escaped XML)
     *   <break time="..."/>  — micro-pause, tuỳ dấu câu cuối từ
     *
     * @return array{0: string, 1: string[]}  [ssml, tokens]
     */
    private function buildSsml(string $text): array
    {
        $tokens = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $parts = [];
        foreach ($tokens as $i => $token) {
            $safe  = $this->renderToken($token);
            $break = $this->breakAfter($token);
            $parts[] = "<mark name=\"w{$i}\"/>{$safe}<break time=\"{$break}\"/>";
        }

        $ssml = '<speak>' . implode(' ', $parts) . '</speak>';

        return [$ssml, $tokens];
    }

    /**
     * Chuyển token thành SSML an toàn, áp dụng <phoneme> override khi cần thiết.
     *
     * ══════════════════════════════════════════════════════════════════
     * NGUYÊN TẮC: Chỉ override khi Neural2 THỰC SỰ đọc sai.
     * Neural2-F xử lý phần lớn ngữ cảnh tốt — can thiệp sai còn tệ hơn không can thiệp.
     * Mỗi entry phải có lý do rõ ràng + test case thực tế.
     * ══════════════════════════════════════════════════════════════════
     *
     * KHÔNG override "the":
     *   "the" có hai cách đọc hợp lệ:
     *     - /ðə/  trước consonant sound: "the lion", "the book"
     *     - /ði/  trước vowel sound:    "the elephant", "the apple"
     *   Neural2-F tự chọn đúng theo ngữ cảnh. Override cứng /ðə/ sẽ
     *   làm "the elephant" → /ðə 'ɛlɪfənt/ — SAI cho trẻ em học phát âm.
     *
     * Override "a" (mạo từ indefinite article):
     *   Neural2 thường đọc từ đơn "a" là /eɪ/ ("ây") thay vì /ə/ ("ơ").
     *   Trong câu như "I have a bird", "a" luôn là weak form → /ə/.
     *   Đây là lỗi đã được confirm qua audio thực tế.
     */
    private function renderToken(string $token): string
    {
        // Tách phần chữ và phần dấu câu cuối (VD: "a," → word="a", punct=",")
        preg_match('/^(.*?)([.,!?;:]*)$/u', $token, $m);
        $word  = $m[1] ?? $token;
        $punct = $m[2] ?? '';

        // ── Phoneme override map ──────────────────────────────────────────────
        // Key   = từ viết thường (case-insensitive match)
        // Value = IPA string
        //
        // TRƯỚC KHI THÊM MỚI: test audio thực tế, xác nhận Neural2 đọc sai.
        // ─────────────────────────────────────────────────────────────────────
        $phonemeMap = [
            // Indefinite article — Neural2 đọc /eɪ/ ("ây"), cần /ə/ ("ơ")
            // Test case: "I have a bird." → nghe thấy "ây" thay vì "ơ"
            'a' => 'ə',
        ];

        $lower = mb_strtolower($word);

        if (isset($phonemeMap[$lower])) {
            $ipa       = $phonemeMap[$lower];
            $safe      = htmlspecialchars($word, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $safePunct = htmlspecialchars($punct, ENT_QUOTES | ENT_XML1, 'UTF-8');

            return "<phoneme alphabet=\"ipa\" ph=\"{$ipa}\">{$safe}</phoneme>{$safePunct}";
        }

        return htmlspecialchars($token, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Xác định thời gian break dựa trên ký tự cuối token.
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

    // ── Private: Google Cloud TTS API ────────────────────────────────────────

    /**
     * Gọi Google Cloud TTS v1 với enableTimePointing.
     * Dùng Service Account OAuth2 Bearer token (Cloud TTS không nhận API key).
     *
     * @return array{0: string, 1: array}  [mp3Binary, timepoints]
     */
    private function synthesize(string $ssml): array
    {
        $response = Http::timeout(30)
            ->withToken($this->getAccessToken())  // Authorization: Bearer {token}
            ->post(self::API_URL, [
                'input'  => ['ssml' => $ssml],

                'voice'  => [
                    'languageCode' => self::LANG,
                    'name'         => env('GOOGLE_TTS_VOICE', self::VOICE),
                ],

                'audioConfig' => [
                    'audioEncoding' => 'MP3',
                    'speakingRate'  => self::SPEAKING_RATE,  // 0.85 → chậm 15%
                    'volumeGainDb'  => self::VOLUME_DB,      // +6 dB → 2× to hơn
                ],

                // Trả về timepoint cho mỗi <mark> trong SSML
                'enableTimePointing' => ['SSML_MARK'],
            ]);

        if (! $response->successful()) {
            throw new \RuntimeException(
                'Google TTS API error ' . $response->status() . ': ' . $response->body()
            );
        }

        $data = $response->json();

        $mp3Content = base64_decode($data['audioContent'] ?? '');
        if (! $mp3Content) {
            throw new \RuntimeException('Google TTS không trả về audioContent. Body: ' . $response->body());
        }

        return [$mp3Content, $data['timepoints'] ?? []];
    }

    /**
     * Lấy OAuth2 access token từ Service Account JSON.
     *
     * Token hợp lệ 1 giờ — đủ cho một lần generate, không cần cache.
     * Để production có nhiều request cùng lúc, có thể cache vào Redis.
     */
    private function getAccessToken(): string
    {
        $jsonPath = config('services.google.tts_account_json');

        if (! $jsonPath) {
            throw new \RuntimeException(
                'GOOGLE_TTS_SERVICE_ACCOUNT_JSON chưa được cấu hình trong .env. '
                . 'Xem hướng dẫn tạo Service Account tại Google Cloud Console.'
            );
        }

        if (! file_exists($jsonPath)) {
            throw new \RuntimeException(
                "Service Account JSON file không tồn tại: {$jsonPath}"
            );
        }

        $keyData = json_decode(file_get_contents($jsonPath), true);
        if (! $keyData) {
            throw new \RuntimeException('Service Account JSON file không hợp lệ.');
        }

        $credentials = new ServiceAccountCredentials(self::SCOPE, $keyData);

        $token = $credentials->fetchAuthToken();

        if (empty($token['access_token'])) {
            throw new \RuntimeException('Không lấy được OAuth2 access token từ Service Account.');
        }

        return $token['access_token'];
    }

    // ── Private: Timepoints → Speechmarks ────────────────────────────────────

    /**
     * Chuyển Google timepoints sang format speechmarks tương thích frontend.
     *
     * Google trả:
     *   [{"markName":"w0","timeSeconds":0.05}, {"markName":"w1","timeSeconds":0.48}]
     *
     * Output (tương thích format Polly đang dùng):
     *   [
     *     {"time":50,  "type":"word","value":"Hello",   "start":0, "end":5},
     *     {"time":480, "type":"word","value":"children","start":6, "end":14},
     *   ]
     */
    private function timepointsToSpeechmarks(array $timepoints, array $tokens, string $text): array
    {
        // Map markName → timeSeconds để lookup O(1)
        $timemap = [];
        foreach ($timepoints as $tp) {
            $timemap[$tp['markName']] = $tp['timeSeconds'];
        }

        $marks      = [];
        $searchFrom = 0;

        foreach ($tokens as $i => $word) {
            $markName = "w{$i}";

            // Bỏ qua từ nếu Google không trả timepoint
            if (! isset($timemap[$markName])) {
                continue;
            }

            // Tìm vị trí từ trong text gốc (để lưu start/end offset)
            $pos = mb_strpos($text, $word, $searchFrom);
            if ($pos === false) {
                $pos = $searchFrom;
            }

            $marks[] = [
                'time'  => (int) round($timemap[$markName] * 1_000), // seconds → ms
                'type'  => 'word',
                'value' => preg_replace('/[^\p{L}\p{N}\']/u', '', $word), // strip punctuation
                'start' => $pos,
                'end'   => $pos + mb_strlen($word),
            ];

            $searchFrom = $pos + mb_strlen($word);
        }

        return $marks;
    }

    // ── Private: S3 upload ────────────────────────────────────────────────────

    private function uploadMp3(string $content, string $slug, string $folder): string
    {
        $path = "{$folder}/{$slug}_" . Str::random(8) . '.mp3';

        Storage::disk('vietnix')->put($path, $content, 'public');

        return Storage::disk('vietnix')->url($path);
    }
}
