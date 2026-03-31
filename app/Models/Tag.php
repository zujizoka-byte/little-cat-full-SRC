<?php

namespace App\Models;

use App\Support\VietnixLittlefoxStories;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    /**
     * @return array{map: array<int, string>, created: int} map: level 1–5 => tag id
     */
    public static function ensureLevelOneToFiveForLittlefoxImport(): array
    {
        $map = [];
        $created = 0;

        for ($n = 1; $n <= 5; $n++) {
            $slug = VietnixLittlefoxStories::levelNumberToTagSlug($n);
            $name = VietnixLittlefoxStories::levelNumberToTagName($n);

            $tag = static::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            if ($tag->wasRecentlyCreated) {
                $created++;
            }

            $map[$n] = $tag->id;
        }

        return ['map' => $map, 'created' => $created];
    }
}
