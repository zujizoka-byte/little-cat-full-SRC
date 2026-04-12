<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphedByMany;

class Narration extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'text',
        'narration_path',
        'speech_marks',
        'created_by_user_id',
        'updated_by_user_id',
    ];

    protected $casts = [
        'speech_marks' => 'array',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    public function questions(): MorphedByMany
    {
        return $this->morphedByMany(Question::class, 'narratable', 'narratables');
    }
}
