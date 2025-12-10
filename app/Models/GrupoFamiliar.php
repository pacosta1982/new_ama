<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupoFamiliar extends Model
{
    use HasFactory;

    protected $table = 'grupo_familiar';

    protected $fillable = [
        'formulario_id',
        'nombre',
        'ci',
        'edad',
        'parentesco',
        'escolaridad',
        'ocupacion',
    ];

    protected $casts = [
        'edad' => 'integer',
    ];

    /**
     * Get the formulario that owns this family member.
     */
    public function formulario(): BelongsTo
    {
        return $this->belongsTo(FormularioInscripcion::class, 'formulario_id');
    }
}
