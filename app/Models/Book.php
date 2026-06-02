<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasUlids;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image_path',
        'language',
        'target_age_min',
        'target_age_max',
        'status',
    ];

    protected $casts = [
        'target_age_min' => 'integer',
        'target_age_max' => 'integer',
    ];

    protected $appends = [
        'cover_image_url',
    ];

    // ── Accessors ────────────────────────────────────────────────────────────

    public function hasCoverImage(): bool
    {
        $path = $this->cover_image_path;

        return $path !== null && trim($path) !== '';
    }

    /** URL hiển thị từ cover_image_path (S3 vietnix hoặc URL đầy đủ đã lưu). */
    public function getCoverImageUrlAttribute(): ?string
    {
        if (! $this->hasCoverImage()) {
            return null;
        }

        $path = trim($this->cover_image_path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('vietnix')->url($path);
    }

    // ── Relationships ────────────────────────────────────────────────────────

    /** Các trang của sách, sắp xếp theo sort_order */
    public function pages(): HasMany
    {
        return $this->hasMany(BookPage::class)->orderBy('sort_order');
    }

    // ── Route model binding ──────────────────────────────────────────────────
    // Admin routes dùng ULID (id), public routes dùng slug thông qua explicit binding.
    // Không override getRouteKeyName() để giữ default = 'id'.
}
