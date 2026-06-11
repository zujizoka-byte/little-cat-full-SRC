<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'question_text',
        'instruction',
        'question_audio',
        'question_type',
        'question_data',
        'correct_answer',
        'points',
        'order_index',
        'level',
        'subject_id',
        'grade_level',
        'content_type',
    ];

    protected $casts = [
        'question_data' => 'array',
        'correct_answer' => 'array',
        'points' => 'integer',
        'order_index' => 'integer',
    ];

    protected $appends = [
        'feature_image',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('order_index');
    }

    public function userAnswers()
    {
        return $this->hasMany(UserAnswer::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function quizAttemptAnswers()
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }

    public function quizzes()
    {
        return $this->belongsToMany(Quiz::class, 'quiz_questions');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function narrations(): MorphToMany
    {
        return $this->morphToMany(Narration::class, 'narratable', 'narratables');
    }

    public function getFeatureImageAttribute($value)
    {
        // Only return image URL if content_type is 'image' and value exists
        if ($this->content_type === 'image') {
            return Storage::disk('public')->url($this->question_text);
        }

        return null;
    }

    public function getInstructionAttribute($value)
    {
        $result = match($value) {
            '<p><br></p>' => null,
            '<p></p>' => null,
            '<p> </p>' => null,
            default => $value,
        };

        return $result;
    }
}
