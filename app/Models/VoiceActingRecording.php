<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoiceActingRecording extends Model
{
    use HasUlids;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    protected $fillable = [
        'user_id',
        'lesson_id',
        'status',
        'error_message',
        'tmp_webm_path',
        'output_disk',
        'output_key',
        'output_url',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
