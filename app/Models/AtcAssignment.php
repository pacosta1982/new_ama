<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtcAssignment extends Model
{
    protected $fillable = [
        'formulario_id',
        'construction_entity_id',
        'descripcion',
        'assigned_by',
    ];

    /**
     * Get the applicant (formulario) for this assignment.
     */
    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioInscripcion::class, 'formulario_id');
    }

    /**
     * Get the construction entity for this assignment.
     */
    public function constructionEntity(): BelongsTo
    {
        return $this->belongsTo(ConstructionEntity::class);
    }

    /**
     * Get the user who assigned this ATC.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
