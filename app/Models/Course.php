<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasUlids;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'description',
        'image',
        'level',
        'is_draft',
        'order_by',
        'seo_tittle',
        'seo_description',
        'price',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_draft' => 'boolean',
        'order_by' => 'integer',
    ];

    protected $appends = [
        'image_url',
    ];

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image;
        if ($image === null || $image === '') {
            return null;
        }
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }
        if (str_starts_with($image, 'Stories/')) {
            return route('media.course-image', $this, absolute: true);
        }

        return Storage::disk('public')->url($image);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)
            ->orderByRaw('(order_number = 0)')
            ->orderBy('order_number')
            ->orderBy('created_at');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function storyHistories(): HasMany
    {
        return $this->hasMany(StoryHistory::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function slugForLittlefoxFolder(string $courseName, string $levelFolder): string
    {
        $base = Str::slug($courseName);
        if ($base === '') {
            $base = 'course-'.substr(md5($courseName), 0, 10);
        }

        return $base.'-'.strtolower($levelFolder);
    }

    public static function firstOrCreateForLittlefoxImport(string $courseName, string $levelFolder): self
    {
        $slug = static::slugForLittlefoxFolder($courseName, $levelFolder);

        return static::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $courseName,
                'description' => 'Nội dung từ Vietnix Stories.',
                'image' => 'courses/placeholder.png',
                'level' => 'easy',
                'seo_tittle' => null,
                'seo_description' => null,
                'price' => null,
                'user_id' => null,
            ]
        );
    }

    public function attachLittlefoxLevelTag(string $tagId): void
    {
        $this->tags()->syncWithoutDetaching([$tagId]);
    }
}

