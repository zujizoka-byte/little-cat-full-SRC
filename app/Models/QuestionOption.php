<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_type',
        'content',
        'option_data',
        'is_correct',
        'order_index',
    ];

    protected $casts = [
        'option_data' => 'array',
        'is_correct' => 'boolean',
        'order_index' => 'integer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
