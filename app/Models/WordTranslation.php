<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WordTranslation extends Model
{
    protected $fillable = [
        'word',
        'source_lang',
        'target_lang',
        'translation',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
    ];
}
