<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduledVisit extends Model
{
    protected $fillable = [
        'formulario_id',
        'construction_entity_id',
        'scheduled_date',
        'status',
        'purpose',
        'notes',
        'completion_notes',
        'completed_at',
        'scheduled_by',
        'completed_by',
    ];

    protected $casts = [
        'scheduled_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pendiente',
        self::STATUS_COMPLETED => 'Completada',
        self::STATUS_CANCELLED => 'Cancelada',
    ];

    /**
     * Get the applicant for this visit.
     */
    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioInscripcion::class, 'formulario_id');
    }

    /**
     * Get the construction entity executing this visit.
     */
    public function constructionEntity(): BelongsTo
    {
        return $this->belongsTo(ConstructionEntity::class);
    }

    /**
     * Get the user who scheduled this visit.
     */
    public function scheduledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }

    /**
     * Get the user who completed this visit.
     */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
