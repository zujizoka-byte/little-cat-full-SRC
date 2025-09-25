<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $fillable = [
        'id',
        'name',
        'name_slug',
        'full_name',
        'type',
    ];

    public $incrementing = false;
    protected $keyType = 'integer';

    /**
     * Get the wards for the province.
     */
    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class, 'province_id', 'id');
    }
}
