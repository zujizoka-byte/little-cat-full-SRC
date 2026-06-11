<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'slug',
        'name',
        'image',
        'component_name',
        'seo_title',
        'seo_description',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<GameHistory>
     */
    public function histories(): HasMany
    {
        return $this->hasMany(GameHistory::class);
    }
}
