<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoringCriterio extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'configuracion',
        'peso',
        'activo',
        'orden',
    ];

    protected $casts = [
        'configuracion' => 'array',
        'activo' => 'boolean',
        'peso' => 'integer',
        'orden' => 'integer',
    ];

    /**
     * Tipos de criterios disponibles
     */
    public const TIPOS = [
        'rango_ingreso' => 'Rango de Ingreso',
        'grupo_familiar' => 'Grupo Familiar',
        'vulnerabilidad' => 'Vulnerabilidad',
        'documentos' => 'Documentos Completos',
        'salud' => 'Condiciones de Salud',
        'edad' => 'Edad del Postulante',
        'estado_civil' => 'Estado Civil',
        'custom' => 'Personalizado',
    ];
}
