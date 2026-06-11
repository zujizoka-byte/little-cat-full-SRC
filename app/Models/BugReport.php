<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BugReport extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'content',
        'lesson_id',
        'course_id',
        'screen_url',
        'user_id',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => self::STATUS_OPEN,
    ];

    /**
     * Get the user who reported the bug
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course related to the bug
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the lesson related to the bug
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questionId(): ?int
    {
        if (! preg_match('/question_id:\s*(\d+)/i', (string) $this->content, $matches)) {
            return null;
        }

        return (int) $matches[1];
    }

    public function lessonUrl(): ?string
    {
        $screenUrl = trim((string) ($this->screen_url ?? ''));
        if ($screenUrl !== '') {
            return $screenUrl;
        }

        $course = $this->relationLoaded('course') ? $this->course : $this->course()->first();
        $lesson = $this->relationLoaded('lesson') ? $this->lesson : $this->lesson()->first();

        if ($course === null || $lesson === null) {
            return null;
        }

        return route('stories.listening', [
            'course' => $course->slug,
            'lesson' => $lesson->id,
        ], absolute: false);
    }
}
