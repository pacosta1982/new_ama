<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rubro extends Model
{
    protected $fillable = [
        'name',
        'description',
        'measurement_unit_id',
        'precio_unitario',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'precio_unitario' => 'decimal:2',
    ];

    /**
     * Get the measurement unit for this rubro.
     */
    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(MeasurementUnit::class);
    }
}
