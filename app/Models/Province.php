<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Province extends Model
{
    protected $fillable = [
        'id',
        'province_code',
        'name',
        'short_name',
        'code',
        'place_type',
        'country',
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
