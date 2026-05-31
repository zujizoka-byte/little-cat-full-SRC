<?php

namespace Database\Seeders\Support;

use InvalidArgumentException;
use RuntimeException;

/**
 * Parses MATH_READING_BANK v1 .txt files into seeder-ready question payloads.
 */
class MathReadingQuestionBankParser
{
    /** @var list<string> */
    public const LEVEL_KEYS = [
        'rd1', 'rd2', 'rd3', 'rd4', 'rd5', 'rd6', 'rd7', 'rd8', 'rd9',
    ];

    public static function dataDirectory(): string
    {
        return database_path('seeders/data/math_reading');
    }

    public static function filePath(string $levelKey): string
    {
        return self::dataDirectory()."/{$levelKey}.txt";
    }

    /**
     * @return array{
     *     meta: array<string, string>,
     *     questions: list<array<string, string>>
     * }
     */
    public static function parseFile(string $levelKey): array
    {
        self::assertLevelKey($levelKey);

        $path = self::filePath($levelKey);
        if (! is_readable($path)) {
            throw new RuntimeException("Bank file not found: {$path}");
        }

        $lines = preg_split('/\r?\n/', (string) file_get_contents($path));
        $meta = [];
        $inHeader = true;

        foreach ($lines as $line) {
            if ($inHeader) {
                if ($line === '---') {
                    $inHeader = false;

                    continue;
                }
                if (preg_match('/^# (\w+):\s*(.+)$/', $line, $matches)) {
                    $meta[$matches[1]] = trim($matches[2]);
                }

                continue;
            }
        }

        $questions = [];
        $current = null;

        foreach ($lines as $line) {
            if ($inHeader) {
                continue;
            }

            if (preg_match('/^id: (\d+)$/', $line, $matches)) {
                if ($current !== null) {
                    $questions[] = $current;
                }
                $current = ['id' => $matches[1]];

                continue;
            }

            if ($current !== null && preg_match('/^(\w+): (.*)$/', $line, $matches)) {
                $current[$matches[1]] = $matches[2];
            }
        }

        if ($current !== null) {
            $questions[] = $current;
        }

        if (($meta['level'] ?? $levelKey) !== $levelKey) {
            throw new InvalidArgumentException(
                "Bank file {$levelKey}.txt header level mismatch: ".($meta['level'] ?? 'missing')
            );
        }

        return [
            'meta' => $meta,
            'questions' => $questions,
        ];
    }

    /**
     * @return list<array{
     *     question_text: string,
     *     instruction: string,
     *     correct_answer: array{value: string},
     *     options: array<int, string>,
     *     question_data: array<string, mixed>
     * }>
     */
    public static function itemsForLevel(string $levelKey): array
    {
        ['meta' => $meta, 'questions' => $questions] = self::parseFile($levelKey);

        $defaultAnswerType = $meta['answer_type'] ?? 'number';
        $items = [];

        foreach ($questions as $index => $row) {
            $items[] = self::normalizeRow($levelKey, $row, $defaultAnswerType, $index + 1);
        }

        return $items;
    }

    public static function gradeLevelFor(string $levelKey): string
    {
        ['meta' => $meta] = self::parseFile($levelKey);

        $grade = $meta['grade'] ?? null;
        if ($grade === null || $grade === '') {
            throw new InvalidArgumentException("Missing # grade: in {$levelKey}.txt");
        }

        return $grade;
    }

    /**
     * @param  array<string, string>  $row
     * @return array{
     *     question_text: string,
     *     instruction: string,
     *     correct_answer: array{value: string},
     *     options: array<int, string>,
     *     question_data: array<string, mixed>
     * }
     */
    private static function normalizeRow(
        string $levelKey,
        array $row,
        string $defaultAnswerType,
        int $sequence
    ): array {
        $bankId = $row['id'] ?? str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
        $en = trim($row['en'] ?? '');
        $vi = trim($row['vi'] ?? '');
        $correct = trim($row['correct'] ?? '');
        $answerType = trim($row['answer_type'] ?? $defaultAnswerType);

        if ($en === '' || $vi === '' || $correct === '') {
            throw new InvalidArgumentException(
                "Invalid question {$levelKey}#{$bankId}: missing en, vi, or correct."
            );
        }

        $minOptions = $answerType === 'text' ? 3 : 4;
        $options = [];
        for ($i = 1; $i <= 4; $i++) {
            $value = trim($row["opt{$i}"] ?? '');
            if ($value === '') {
                break;
            }
            $options[] = $value;
        }

        if (count($options) < $minOptions) {
            throw new InvalidArgumentException(
                "Invalid question {$levelKey}#{$bankId}: expected at least {$minOptions} options."
            );
        }

        if (count(array_unique($options)) < count($options)) {
            throw new InvalidArgumentException(
                "Invalid question {$levelKey}#{$bankId}: duplicate options."
            );
        }

        if (! in_array($correct, $options, true)) {
            throw new InvalidArgumentException(
                "Invalid question {$levelKey}#{$bankId}: correct answer not in options."
            );
        }

        if ($answerType === 'number' && ! is_numeric($correct)) {
            throw new InvalidArgumentException(
                "Invalid question {$levelKey}#{$bankId}: numeric answer_type requires numeric correct."
            );
        }

        $questionData = [
            'answer_type' => $answerType,
            'bank_id' => $bankId,
        ];

        if ($answerType === 'number') {
            $questionData['correct_value'] = (int) $correct;
        }

        return [
            'question_text' => $en,
            'instruction' => $vi,
            'correct_answer' => ['value' => $correct],
            'options' => $options,
            'question_data' => $questionData,
        ];
    }

    private static function assertLevelKey(string $levelKey): void
    {
        if (! in_array($levelKey, self::LEVEL_KEYS, true)) {
            throw new InvalidArgumentException("Unknown level key: {$levelKey}");
        }
    }
}
