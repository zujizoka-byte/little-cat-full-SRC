<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameHistory;
use App\Models\GameHistoryQuestion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class GameHistoryController extends Controller
{
    /**
     * List completed rounds for the current user / game / optional level.
     */
    public function index(Request $request, Game $game): JsonResponse
    {
        $validated = $request->validate([
            'level' => 'sometimes|string|max:40',
        ]);

        $query = GameHistory::query()
            ->where('user_id', $request->user()->id)
            ->where('game_id', $game->getKey())
            ->orderByDesc('created_at')
            ->limit(50);

        if (isset($validated['level']) && $validated['level'] !== '') {
            $query->where('level', $validated['level']);
        }

        $histories = $query->get([
            'id',
            'level',
            'question_count',
            'total_points',
            'total_correct',
            'total_failed',
            'created_at',
        ]);

        return response()->json([
            'histories' => $histories,
        ]);
    }

    /**
     * Top 10 users by total accumulated points for a game.
     * Sums all points across all rounds per user.
     * Response is cached for 1 hour to reduce DB load.
     */
    public function topUsers(Request $request, Game $game): JsonResponse
    {
        $validated = $request->validate([
            'level' => 'sometimes|string|max:40',
        ]);

        $level = isset($validated['level']) && $validated['level'] !== ''
            ? (string) $validated['level']
            : null;

        $cacheKey = 'games:'.$game->getKey().':leaderboard:top10:'.($level ?? 'all');

        $users = Cache::remember($cacheKey, now()->addHour(), function () use ($game, $level) {
            $query = GameHistory::query()
                ->with(['user:id,name,avatar'])
                ->where('game_id', $game->getKey())
                ->select(
                    'user_id',
                    DB::raw('SUM(total_points) as total_score'),
                    DB::raw('SUM(total_correct) as total_correct_sum'),
                    DB::raw('SUM(total_failed) as total_failed_sum'),
                    DB::raw('SUM(question_count) as question_count_sum'),
                    DB::raw('MAX(created_at) as last_played_at')
                )
                ->groupBy('user_id');

            if ($level !== null) {
                $query->where('level', $level);
            }

            return $query
                ->orderByDesc('total_score')
                ->orderByDesc('total_correct_sum')
                ->orderBy('total_failed_sum')
                ->orderByDesc('last_played_at')
                ->take(10)
                ->get()
                ->map(function (GameHistory $record): array {
                    $questionCountSum = max(0, (int) $record->question_count_sum);
                    $correctSum = max(0, (int) $record->total_correct_sum);
                    $accuracy = $questionCountSum > 0
                        ? (int) round(($correctSum / $questionCountSum) * 100)
                        : 0;

                    return [
                        'user_id' => $record->user_id,
                        'name' => (string) ($record->user?->name ?? 'Nguoi choi'),
                        'avatar' => $record->user?->avatar,
                        'score' => (int) $record->total_score,
                        'accuracy' => $accuracy,
                    ];
                })
                ->all();
        });

        return response()->json([
            'users' => $users,
            'cached_for_seconds' => 3600,
        ]);
    }

    /**
     * Persist one completed round (e.g. 20 questions → Victory screen).
     */
    public function store(Request $request, Game $game): JsonResponse
    {
        $validated = $request->validate([
            'level' => 'required|string|max:40',
            'question_count' => 'required|integer|min:1|max:200',
            'total_correct' => 'required|integer|min:0|max:250',
            'total_failed' => 'required|integer|min:0|max:250',
            'total_points' => 'required|integer|min:0',
            'questions' => 'required|array|min:1',
            'questions.*.question_index' => 'required|integer|min:1',
            'questions.*.question_snapshot' => 'required|array',
            'questions.*.user_answer' => 'nullable|string|max:64',
            'questions.*.is_correct' => 'required|boolean',
        ]);

        $qc = (int) $validated['question_count'];
        $tc = (int) $validated['total_correct'];
        $tf = (int) $validated['total_failed'];

        abort_if($qc !== $tc + $tf, 422, __('Invalid totals versus question_count.'));
        abort_if(count($validated['questions']) !== $qc, 422, __('questions length must equal question_count.'));

        $sortedQuestions = collect($validated['questions'])->sortBy('question_index')->values();
        abort_if($sortedQuestions->count() !== $qc, 422, __('Sorted questions length must equal question_count.'));

        foreach ($sortedQuestions->all() as $i => $row) {
            abort_if(isset($row['question_index']) && (int) $row['question_index'] !== $i + 1, 422, __('Invalid sequential question indexes.'));
        }

        $historyId = '';
        DB::transaction(function () use ($request, $game, $sortedQuestions, $validated, $qc, $tc, $tf, &$historyId): void {
            $history = GameHistory::create([
                'user_id' => $request->user()->id,
                'game_id' => $game->getKey(),
                'level' => $validated['level'],
                'question_count' => $qc,
                'total_points' => (int) $validated['total_points'],
                'total_correct' => $tc,
                'total_failed' => $tf,
            ]);
            $historyId = $history->getKey();

            foreach ($sortedQuestions->all() as $row) {
                GameHistoryQuestion::create([
                    'game_history_id' => $history->getKey(),
                    'question_index' => $row['question_index'],
                    'question_snapshot' => $row['question_snapshot'],
                    'user_answer' => $row['user_answer'],
                    'is_correct' => $row['is_correct'],
                ]);
            }
        });

        // Bust leaderboard cache immediately after a new completed round.
        Cache::forget('games:'.$game->getKey().':leaderboard:top10:all');
        Cache::forget('games:'.$game->getKey().':leaderboard:top10:'.$validated['level']);

        return response()->json([
            'id' => $historyId,
            'saved' => true,
        ], 201);
    }
}
