<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ward extends Model
{
    protected $fillable = [
        'id',
        'province_id',
        'name',
        'slug',
        'type',
        'name_with_type',
        'path',
        'path_with_type',
    ];

    public $incrementing = false;
    protected $keyType = 'integer';

    /**
     * Get the province that owns the ward.
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }
}
