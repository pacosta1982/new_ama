<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConstructionEntity extends Model
{
    protected $fillable = [
        'name',
        'email',
        'bank_name',
        'cta_cte',
        'razon_social',
        'nro_ci',
        'representante',
    ];

    /**
     * Get the ATC assignments for this construction entity.
     */
    public function atcAssignments(): HasMany
    {
        return $this->hasMany(AtcAssignment::class);
    }

    /**
     * Get the scheduled visits for this construction entity.
     */
    public function scheduledVisits(): HasMany
    {
        return $this->hasMany(ScheduledVisit::class);
    }
}
