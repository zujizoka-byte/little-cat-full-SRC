<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameHistoryQuestion extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'game_history_id',
        'question_index',
        'question_snapshot',
        'user_answer',
        'is_correct',
    ];

    protected function casts(): array
    {
        return [
            'question_snapshot' => 'array',
            'is_correct' => 'boolean',
        ];
    }

    public function history(): BelongsTo
    {
        return $this->belongsTo(GameHistory::class, 'game_history_id');
    }
}
