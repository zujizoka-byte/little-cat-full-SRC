<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerDataJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_url',
        'level',
        'folder_name',
        'status',
        'request',
        'response',
    ];

    protected function casts(): array
    {
        return [
            'request' => 'array',
            'response' => 'array',
        ];
    }
}
