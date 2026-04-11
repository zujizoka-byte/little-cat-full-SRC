<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'feature_image',
        'seo_title',
        'seo_description',
        'type',
        'topic_id',
        'subject_id',
        'grade_level',
        'difficulty',
        'time_limit',
        'total_questions',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'time_limit' => 'integer',
        'total_questions' => 'integer',
        'difficulty' => 'integer',
    ];

    protected $appends = [
        'time_limit_label',
        'grade_level_label',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order_index');
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    public function getFeatureImageAttribute($value)
    {
        return $value ? Storage::disk('public')->url($value) : null;
    }

    public function getTimeLimitLabelAttribute()
    {
        return $this->time_limit ? $this->time_limit . ' phút' : 'Tự do';
    }

    public function getGradeLevelLabelAttribute()
    {
        $gradeLevels = [
            'kindergarten' => 'Mầm non',
            'grade_1' => 'Lớp 1',
            'grade_2' => 'Lớp 2',
            'grade_3' => 'Lớp 3',
            'grade_4' => 'Lớp 4',
            'grade_5' => 'Lớp 5',
            'grade_6' => 'Lớp 6',
            'grade_7' => 'Lớp 7',
            'grade_8' => 'Lớp 8',
            'grade_9' => 'Lớp 9',
            'grade_10' => 'Lớp 10',
            'grade_11' => 'Lớp 11',
            'grade_12' => 'Lớp 12',
        ];

        return $gradeLevels[$this->grade_level] ?? 'Không xác định';
    }
}
