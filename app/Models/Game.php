<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
