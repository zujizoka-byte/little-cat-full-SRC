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
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function isMultiLine(): bool
    {
        return $this->type === 'multi_line';
    }

    public function isSingleLine(): bool
    {
        return $this->type === 'single_line';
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
