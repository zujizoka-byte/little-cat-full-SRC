<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameHistory extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'user_id',
        'game_id',
        'level',
        'question_count',
        'total_points',
        'total_correct',
        'total_failed',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    /**
     * Ordered 1..n for the round.
     *
     * @return HasMany<GameHistoryQuestion>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(GameHistoryQuestion::class)->orderBy('question_index');
    }
}
