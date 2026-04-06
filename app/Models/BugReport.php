<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BugReport extends Model
{
    protected $fillable = [
        'content',
        'lesson_id',
        'course_id',
        'screen_url',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
}
