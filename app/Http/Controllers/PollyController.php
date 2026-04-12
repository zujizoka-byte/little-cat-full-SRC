<?php

namespace App\Http\Controllers;

use Aws\Polly\PollyClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PollyController extends Controller
{
    public function synthesize(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => ['required', 'string', 'max:3000'],
            'mode' => ['nullable', 'in:normal,word_by_word'],
            'break_ms' => ['nullable', 'integer', 'min:80', 'max:1200'],
            'rate_percent' => ['nullable', 'integer', 'min:20', 'max:200'],
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $text = $request->input('text');
        $mode = $request->input('mode', 'normal');
        $breakMs = (int) $request->input('break_ms', 200);
        $ratePercent = (int) $request->input('rate_percent', 80);

        // Polly SSML rate should be keyword or percent value like "75%".
        $prosodyRate = $ratePercent . '%';

        if ($mode === 'word_by_word') {
            $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $escapedWords = array_map(
                fn ($word) => htmlspecialchars($word, ENT_QUOTES | ENT_XML1, 'UTF-8'),
                $words
            );
            $separator = ' <break time="' . $breakMs . 'ms"/> ';
            $wordByWordBody = implode($separator, $escapedWords);
            $ssmlText = '<speak><prosody rate="' . $prosodyRate . '">' . $wordByWordBody . '</prosody></speak>';
        } else {
            $escapedText = htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $ssmlText = '<speak><prosody rate="' . $prosodyRate . '">' . $escapedText . '</prosody></speak>';
        }

        $client = new PollyClient([
            'version' => 'latest',
            'region'  => config('services.polly.region', 'us-east-1'),
            'credentials' => [
                'key'    => config('services.polly.key'),
                'secret' => config('services.polly.secret'),
            ],
        ]);

        $result = $client->synthesizeSpeech([
            'Text'         => $ssmlText,
            'OutputFormat' => 'mp3',
            'TextType'     => 'ssml',
            'VoiceId'      => 'Danielle',
            'Engine'       => 'neural',
            'LanguageCode' => 'en-US',
        ]);

        $audioStream = $result->get('AudioStream')->getContents();

        // Upload to Vietnix S3: local env uses separate folder
        $appEnv = config('app.env', 'local');
        $folder = $appEnv === 'local' ? 'local_narrations' : 'narrations';
        $filename = Str::slug(substr($text, 0, 50)) . '_' . Str::random(12) . '.mp3';
        $s3Path = "$folder/$filename";
        
        Storage::disk('vietnix')->put($s3Path, $audioStream, 'public');
        
        $narrationUrl = Storage::disk('vietnix')->url($s3Path);

        return response()->json([
            'success' => true,
            'narration_path' => $narrationUrl,
        ], 201);
    }
}
