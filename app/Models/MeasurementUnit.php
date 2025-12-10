<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeasurementUnit extends Model
{
    protected $fillable = [
        'name',
        'symbol',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get the rubros that use this measurement unit.
     */
    public function rubros(): HasMany
    {
        return $this->hasMany(Rubro::class);
    }
}
