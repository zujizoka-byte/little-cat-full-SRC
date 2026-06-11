<?php

namespace App\Http\Controllers\Admin\Books;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLine;
use App\Models\BookPage;
use App\Services\Books\BookTtsService;
use Illuminate\Http\JsonResponse;

class GenerateBookLineAudioController extends Controller
{
    public function __invoke(Book $book, BookPage $page, BookLine $line): JsonResponse
    {
        if (empty(trim($line->text))) {
            return response()->json(['error' => 'Dòng chưa có nội dung text.'], 422);
        }

        try {
            $result = (new BookTtsService())->generateForLine($line, $book);

            return response()->json([
                'success'     => true,
                'audio_url'   => $result['audio_url'],
                'speechmarks' => $result['speechmarks'],
            ]);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'Lỗi tạo audio: ' . $e->getMessage(),
            ], 500);
        }
    }
}
