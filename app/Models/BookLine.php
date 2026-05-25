<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BookLine extends Model
{
    use HasUlids;
    use HasFactory;

    protected $fillable = [
        'book_page_id',
        'sort_order',
        'text',
        'image_path',
        'image_type',
        'audio_path',
        'speechmarks',
    ];

    protected $casts = [
        'sort_order'   => 'integer',
        // Tự động decode/encode JSON khi truy cập thuộc tính
        'speechmarks'  => 'array',
        'image_type'   => 'string',
    ];

    protected $appends = [
        'image_url',
        'audio_url',
    ];

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getImageUrlAttribute(): ?string
    {
        $path = $this->image_path;

        if ($path === null || $path === '') {
            return null;
        }

        // Emoji — frontend dùng image_path trực tiếp để hiển thị
        if ($this->image_type === 'emoji') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function getAudioUrlAttribute(): ?string
    {
        $path = $this->audio_path;

        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function page(): BelongsTo
    {
        return $this->belongsTo(BookPage::class, 'book_page_id');
    }
}
