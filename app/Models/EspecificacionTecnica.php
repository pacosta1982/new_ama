<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EspecificacionTecnica extends Model
{
    protected $table = 'especificaciones_tecnicas';

    protected $fillable = [
        'formulario_id',
        'rubro_id',
        'cantidad',
        'precio_actual',
        'observaciones',
        'created_by',
    ];

    protected $casts = [
        'cantidad' => 'decimal:2',
        'precio_actual' => 'decimal:2',
    ];

    /**
     * Get the applicant for this specification.
     */
    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioInscripcion::class, 'formulario_id');
    }

    /**
     * Get the rubro for this specification.
     */
    public function rubro(): BelongsTo
    {
        return $this->belongsTo(Rubro::class);
    }

    /**
     * Get the user who created this specification.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Calculate the total cost based on cantidad and precio_actual.
     */
    public function getCostoTotalAttribute(): float
    {
        return $this->cantidad * $this->precio_actual;
    }

    /**
     * Calculate the difference between precio_actual and rubro's precio_unitario.
     */
    public function getDiferenciaPrecioAttribute(): ?float
    {
        if (!$this->rubro || !$this->rubro->precio_unitario) {
            return null;
        }

        return $this->precio_actual - $this->rubro->precio_unitario;
    }

    /**
     * Calculate the percentage difference between precio_actual and rubro's precio_unitario.
     */
    public function getPorcentajeDiferenciaAttribute(): ?float
    {
        if (!$this->rubro || !$this->rubro->precio_unitario || $this->rubro->precio_unitario == 0) {
            return null;
        }

        return (($this->precio_actual - $this->rubro->precio_unitario) / $this->rubro->precio_unitario) * 100;
    }
}
