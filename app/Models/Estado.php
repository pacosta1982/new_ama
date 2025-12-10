<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'color',
        'descripcion',
        'orden',
        'es_inicial',
        'es_final',
        'activo',
    ];

    protected $casts = [
        'orden' => 'integer',
        'es_inicial' => 'boolean',
        'es_final' => 'boolean',
        'activo' => 'boolean',
    ];

    /**
     * Get the applicants in this state.
     */
    public function formularios(): HasMany
    {
        return $this->hasMany(FormularioInscripcion::class, 'estado_id');
    }

    /**
     * Get the states that this state can transition to.
     */
    public function transicionesPermitidas(): BelongsToMany
    {
        return $this->belongsToMany(
            Estado::class,
            'estado_transiciones',
            'estado_origen_id',
            'estado_destino_id'
        )->withTimestamps();
    }

    /**
     * Get the states that can transition to this state.
     */
    public function transicionesOrigen(): BelongsToMany
    {
        return $this->belongsToMany(
            Estado::class,
            'estado_transiciones',
            'estado_destino_id',
            'estado_origen_id'
        )->withTimestamps();
    }
}
