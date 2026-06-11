<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookPage extends Model
{
    use HasUlids;
    use HasFactory;

    protected $fillable = [
        'book_id',
        'sort_order',
        'type',
        'letter',
        'color',
        'page_image_path',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getPageImageUrlAttribute(): ?string
    {
        $path = $this->page_image_path;

        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function isMultiLine(): bool
    {
        return $this->type === 'multi_line';
    }

    public function isSingleLine(): bool
    {
        return $this->type === 'single_line';
    }

    public function isMultiLineOneImage(): bool
    {
        return $this->type === 'multi_line_one_image';
    }

    public function isMultiLineOneImageFull(): bool
    {
        return $this->type === 'multi_line_one_image_full';
    }

    public function hasPageImage(): bool
    {
        return in_array($this->type, ['multi_line_one_image', 'multi_line_one_image_full'], true);
    }

    // ── Relationships ────────────────────────────────────────────────────────

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** Các dòng trong trang, sắp xếp theo sort_order */
    public function lines(): HasMany
    {
        return $this->hasMany(BookLine::class)->orderBy('sort_order');
    }
}
