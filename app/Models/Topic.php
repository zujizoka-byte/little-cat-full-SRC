<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Topic extends Model
{
    use HasFactory, HasUlids;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'feature_image',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'id' => 'string',
    ];

    public function getFeatureImageAttribute($value)
    {
        return $value ? Storage::disk('public')->url($value) : null;
    }
}
