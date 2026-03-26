<?php

namespace App\Models;

use App\Helpers\R2StorageHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Video extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'file_path',
        'user_id',
    ];

    protected $appends = [
        'public_url',
    ];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function getPublicUrlAttribute(): ?string
    {
        if (!$this->file_path) {
            return null;
        }

        return R2StorageHelper::publicUrl($this->file_path);
    }
}

