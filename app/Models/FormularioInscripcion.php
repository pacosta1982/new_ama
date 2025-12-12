<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FormularioInscripcion extends Model
{
    use HasFactory;

    protected $table = 'formulario_inscripcion';

    protected $fillable = [
        'estado_id',
        'fecha_envio',
        // Postulante
        'postulante_nombre',
        'postulante_ci',
        'postulante_fecha_nacimiento',
        'postulante_estado_civil',
        'postulante_edad',
        'postulante_nacionalidad',
        'postulante_escolaridad',
        'postulante_telefono',
        'postulante_contacto_alternativo',
        'postulante_email',
        'postulante_profesion',
        'postulante_actividad',
        'postulante_ingreso',
        'postulante_ruc_activo',
        // Inmueble
        'inmueble_titulo_propiedad',
        'inmueble_comprobante_pago',
        'inmueble_otro_documento',
        'inmueble_conexion_ande',
        'inmueble_finca_matricula',
        'inmueble_direccion',
        'inmueble_barrio',
        'inmueble_municipio',
        'inmueble_padron',
        'inmueble_subsidio_anterior',
        // Pareja
        'pareja_nombre',
        'pareja_ci',
        'pareja_fecha_nacimiento',
        'pareja_estado_civil',
        'pareja_edad',
        'pareja_nacionalidad',
        'pareja_escolaridad',
        'pareja_telefono',
        'pareja_email',
        'pareja_profesion',
        'pareja_actividad',
        'pareja_ingreso',
        'pareja_ruc_activo',
        'pareja_subsidio_anterior',
        // Compromiso
        'compromiso_ahorro',
        'compromiso_cooperativa',
        // Salud
        'salud_discapacidad',
        'salud_tipo_discapacidad',
        'salud_embarazo',
        'salud_gestacion',
        'salud_enfermedad',
        'salud_enfermedad_descripcion',
        'salud_responsable_cuidados',
        'salud_afecta_actividades',
        // Identidad
        'identidad_grupo_etnico',
        'identidad_grupo_etnico_otro',
        'identidad_genero',
        'identidad_genero_otro',
        // Documentos
        'doc_cedula',
        'doc_titulo',
        'doc_comprobante_ingreso',
        'doc_sociales',
        // Mejoras
        'mejoras',
        'observaciones',
        // Diagnostico Tecnico
        'diagnostico_tecnico',
        'diagnostico_tecnico_fecha',
    ];

    protected $casts = [
        'fecha_envio' => 'datetime',
        'diagnostico_tecnico_fecha' => 'datetime',
        'postulante_fecha_nacimiento' => 'date',
        'postulante_edad' => 'integer',
        'postulante_ingreso' => 'decimal:2',
        'postulante_ruc_activo' => 'boolean',
        'pareja_fecha_nacimiento' => 'date',
        'pareja_edad' => 'integer',
        'pareja_ingreso' => 'decimal:2',
        'pareja_ruc_activo' => 'boolean',
        'pareja_subsidio_anterior' => 'boolean',
        'salud_discapacidad' => 'boolean',
        'salud_embarazo' => 'boolean',
        'salud_enfermedad' => 'boolean',
        'salud_responsable_cuidados' => 'boolean',
        'salud_afecta_actividades' => 'boolean',
        'doc_cedula' => 'boolean',
        'doc_titulo' => 'boolean',
        'doc_comprobante_ingreso' => 'boolean',
        'doc_sociales' => 'boolean',
    ];

    /**
     * Get the family members for this application.
     */
    public function grupoFamiliar(): HasMany
    {
        return $this->hasMany(GrupoFamiliar::class, 'formulario_id');
    }

    /**
     * Get the estado for this application.
     */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }

    /**
     * Get the score for this application.
     */
    public function score(): HasOne
    {
        return $this->hasOne(ApplicantScore::class, 'formulario_id');
    }

    /**
     * Get the ATC assignment for this application.
     */
    public function atcAssignment(): HasOne
    {
        return $this->hasOne(AtcAssignment::class, 'formulario_id');
    }

    /**
     * Get the scheduled visits for this application.
     */
    public function scheduledVisits(): HasMany
    {
        return $this->hasMany(ScheduledVisit::class, 'formulario_id');
    }

    /**
     * Get the technical specifications for this applicant.
     */
    public function especificacionesTecnicas(): HasMany
    {
        return $this->hasMany(EspecificacionTecnica::class, 'formulario_id');
    }
}
