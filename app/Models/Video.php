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
        'voice_acting_public_url',
    ];

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function videoSteps(): HasMany
    {
        return $this->hasMany(VideoStep::class);
    }

    public function getPublicUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return route('media.video', $this, absolute: true);
    }

    public function getVoiceActingPublicUrlAttribute(): ?string
    {
        $voicePath = (string) ($this->voice_acting_file ?? '');
        if ($voicePath === '') {
            return null;
        }

        return route('media.video-voice-acting', $this, absolute: true);
    }

    public function getSubtitleVttAttribute(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        // Trả về route (controller sẽ serve file với CORS header)
        return route('media.video-subtitle-vtt', $this, absolute: true);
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

    protected static function booted(): void
    {
        static::deleting(function (Video $video) {
            if ($video->isForceDeleting()) {
                $video->videoSteps()->forceDelete();
            } else {
                $video->videoSteps()->delete();
            }
        });

        static::restoring(function (Video $video) {
            $video->videoSteps()->restore();
        });
    }
}
