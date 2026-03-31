<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Video extends Model
{
    use HasUlids;
    use HasFactory;
    use SoftDeletes;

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
        if (! $this->file_path) {
            return null;
        }

        return Storage::disk('vietnix')->url($this->file_path);
    }

    public static function firstOrCreateForLittlefoxImport(string $filePath, string $name, ?int $userId): self
    {
        $video = static::query()->firstOrCreate(
            ['file_path' => $filePath],
            [
                'name' => $name,
                'user_id' => $userId,
            ]
        );

        if ($userId !== null && $video->user_id !== $userId) {
            $video->user_id = $userId;
            $video->save();
        }

        return $video;
    }
}
