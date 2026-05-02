<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WordTranslation extends Model
{
    protected $fillable = [
        'translatable_type',
        'translatable_id',
        'word',
        'sentence',
        'sentence_hash',
        'source_lang',
        'target_lang',
        'translation',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function translatable(): MorphTo
    {
        return $this->morphTo();
    }
}
