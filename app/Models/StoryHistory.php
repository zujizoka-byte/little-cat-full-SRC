<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoryHistory extends Model
{
    use HasFactory;

    protected $table = 'story_histories';

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'listening',
        'reading',
        'quiz',
        'voice_acting',
        'is_done',
        'started_at',
        'done_at',
    ];

    protected $casts = [
        'listening' => 'boolean',
        'reading' => 'boolean',
        'quiz' => 'boolean',
        'voice_acting' => 'boolean',
        'is_done' => 'boolean',
        'started_at' => 'datetime',
        'done_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (StoryHistory $storyHistory) {
            if (
                $storyHistory->listening &&
                $storyHistory->reading &&
                $storyHistory->quiz &&
                $storyHistory->voice_acting
            ) {
                $storyHistory->is_done = true;
            }

            $hasStartedAnyActivity = (
                $storyHistory->listening ||
                $storyHistory->reading ||
                $storyHistory->quiz ||
                $storyHistory->voice_acting ||
                $storyHistory->is_done
            );

            if ($hasStartedAnyActivity && $storyHistory->started_at === null) {
                $storyHistory->started_at = now();
            }

            if ($storyHistory->is_done) {
                $storyHistory->done_at ??= now();
            } else {
                $storyHistory->done_at = null;
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }
}
