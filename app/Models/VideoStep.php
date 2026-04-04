<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class VideoStep extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'video_id',
        'step',
        'start_time',
        'end_time',
        'content',
    ];

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }
}
