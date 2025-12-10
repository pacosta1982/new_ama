<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantScore extends Model
{
    protected $fillable = [
        'formulario_id',
        'puntaje_total',
        'detalle_puntajes',
        'calculado_at',
    ];

    protected $casts = [
        'puntaje_total' => 'decimal:2',
        'detalle_puntajes' => 'array',
        'calculado_at' => 'datetime',
    ];

    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioInscripcion::class, 'formulario_id');
    }
}
