<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Lesson extends Model
{
    use HasUlids;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'course_id',
        'video_id',
        'quiz_id',
        'order_number',
        'seo_tittle',
        'seo_description',
    ];

    protected $casts = [
        'order_number' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function storyHistories(): HasMany
    {
        return $this->hasMany(StoryHistory::class);
    }

    public static function updateOrCreateForLittlefoxImport(
        Course $course,
        Video $video,
        string $name,
        int $orderNumber
    ): self {
        return static::query()->updateOrCreate(
            [
                'course_id' => $course->id,
                'video_id' => $video->id,
            ],
            [
                'name' => $name,
                'order_number' => $orderNumber,
                'seo_tittle' => null,
                'seo_description' => null,
            ]
        );
    }
}

