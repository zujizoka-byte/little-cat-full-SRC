<?php

namespace App\Models;

use App\Support\Filesystem\PublicAssetUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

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
        'output_webm_key',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    protected $appends = [
        'is_expired',
        'voice_acting_url',
        'voice_acting_webm_url',
    ];

    public function getIsExpiredAttribute(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        if ($this->expires_at === null) {
            return false;
        }

        return $this->expires_at->isPast();
    }

    public function getVoiceActingUrlAttribute(): ?string
    {
        $disk = trim((string) ($this->output_disk ?? ''));
        $key = trim((string) ($this->output_key ?? ''));

        if ($disk !== '' && $key !== '') {
            return url($this->output_url);
        }

        return null;
    }

    /**
     * URL file WebM nguồn (cùng output_disk) để phát trên trình duyệt hỗ trợ WebM.
     */
    public function getVoiceActingWebmUrlAttribute(): ?string
    {
        $disk = trim((string) ($this->output_disk ?? ''));
        $key = trim((string) ($this->output_webm_key ?? ''));

        if ($disk !== '' && $key !== '') {
            return PublicAssetUrl::forDisk($disk, $key);
        }

        return null;
    }

    /**
     * Bản ghi còn trong thời hạn lưu: không có expires_at hoặc thời điểm hết hạn sau bây giờ.
     * Dùng Carbon/now theo múi giờ ứng dụng.
     */
    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where('status', '!=', 'expired')
            ->where(function (Builder $q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            });
    }
}
