<?php

namespace App\Services;

use App\Models\FormularioInscripcion;
use App\Models\ScoringCriterio;
use App\Models\ApplicantScore;

class ScoringService
{
    /**
     * Calculate score for an applicant
     */
    public function calculateScore(FormularioInscripcion $applicant): ApplicantScore
    {
        $criterios = ScoringCriterio::where('activo', true)
            ->orderBy('orden')
            ->get();

        $detallePuntajes = [];
        $puntajeTotal = 0;

        foreach ($criterios as $criterio) {
            $puntaje = $this->calculateCriterioScore($applicant, $criterio);
            $puntajePonderado = $puntaje * $criterio->peso;

            $detallePuntajes[] = [
                'criterio_id' => $criterio->id,
                'criterio_nombre' => $criterio->nombre,
                'puntaje_base' => $puntaje,
                'peso' => $criterio->peso,
                'puntaje_ponderado' => $puntajePonderado,
            ];

            $puntajeTotal += $puntajePonderado;
        }

        // Update or create score
        return ApplicantScore::updateOrCreate(
            ['formulario_id' => $applicant->id],
            [
                'puntaje_total' => $puntajeTotal,
                'detalle_puntajes' => $detallePuntajes,
                'calculado_at' => now(),
            ]
        );
    }

    /**
     * Calculate score for a specific criterio
     */
    protected function calculateCriterioScore(FormularioInscripcion $applicant, ScoringCriterio $criterio): float
    {
        return match ($criterio->tipo) {
            'rango_ingreso' => $this->calculateIngresoScore($applicant, $criterio->configuracion),
            'grupo_familiar' => $this->calculateGrupoFamiliarScore($applicant, $criterio->configuracion),
            'vulnerabilidad' => $this->calculateVulnerabilidadScore($applicant, $criterio->configuracion),
            'documentos' => $this->calculateDocumentosScore($applicant, $criterio->configuracion),
            'salud' => $this->calculateSaludScore($applicant, $criterio->configuracion),
            'edad' => $this->calculateEdadScore($applicant, $criterio->configuracion),
            'estado_civil' => $this->calculateEstadoCivilScore($applicant, $criterio->configuracion),
            default => 0,
        };
    }

    /**
     * Calculate score based on income range
     */
    protected function calculateIngresoScore(FormularioInscripcion $applicant, array $config): float
    {
        $ingreso = $applicant->postulante_ingreso ?? 0;

        foreach ($config['rangos'] ?? [] as $rango) {
            $min = $rango['min'] ?? 0;
            $max = $rango['max'] ?? PHP_INT_MAX;

            if ($ingreso >= $min && $ingreso <= $max) {
                return $rango['puntos'] ?? 0;
            }
        }

        return 0;
    }

    /**
     * Calculate score based on family group size
     */
    protected function calculateGrupoFamiliarScore(FormularioInscripcion $applicant, array $config): float
    {
        $numeroIntegrantes = $applicant->grupoFamiliar()->count();

        foreach ($config['rangos'] ?? [] as $rango) {
            $min = $rango['min'] ?? 0;
            $max = $rango['max'] ?? PHP_INT_MAX;

            if ($numeroIntegrantes >= $min && $numeroIntegrantes <= $max) {
                return $rango['puntos'] ?? 0;
            }
        }

        return 0;
    }

    /**
     * Calculate score based on vulnerability factors
     */
    protected function calculateVulnerabilidadScore(FormularioInscripcion $applicant, array $config): float
    {
        $puntaje = 0;

        // Discapacidad
        if ($applicant->salud_discapacidad && isset($config['discapacidad_puntos'])) {
            $puntaje += $config['discapacidad_puntos'];
        }

        // Embarazo
        if ($applicant->salud_embarazo && isset($config['embarazo_puntos'])) {
            $puntaje += $config['embarazo_puntos'];
        }

        // Enfermedad crónica
        if ($applicant->salud_enfermedad && isset($config['enfermedad_puntos'])) {
            $puntaje += $config['enfermedad_puntos'];
        }

        // Jefe de hogar (si no tiene pareja)
        if (empty($applicant->pareja_nombre) && isset($config['jefe_hogar_puntos'])) {
            $puntaje += $config['jefe_hogar_puntos'];
        }

        return $puntaje;
    }

    /**
     * Calculate score based on documents completion
     */
    protected function calculateDocumentosScore(FormularioInscripcion $applicant, array $config): float
    {
        $documentosCompletos = 0;
        $documentosTotal = 4;

        if ($applicant->doc_cedula) $documentosCompletos++;
        if ($applicant->doc_titulo) $documentosCompletos++;
        if ($applicant->doc_comprobante_ingreso) $documentosCompletos++;
        if ($applicant->doc_sociales) $documentosCompletos++;

        $porcentaje = ($documentosCompletos / $documentosTotal) * 100;

        return ($porcentaje / 100) * ($config['puntos_max'] ?? 10);
    }

    /**
     * Calculate score based on health conditions
     */
    protected function calculateSaludScore(FormularioInscripcion $applicant, array $config): float
    {
        $puntaje = 0;

        if ($applicant->salud_discapacidad && isset($config['discapacidad_puntos'])) {
            $puntaje += $config['discapacidad_puntos'];
        }

        if ($applicant->salud_embarazo && isset($config['embarazo_puntos'])) {
            $puntaje += $config['embarazo_puntos'];
        }

        if ($applicant->salud_enfermedad && isset($config['enfermedad_puntos'])) {
            $puntaje += $config['enfermedad_puntos'];
        }

        if ($applicant->salud_responsable_cuidados && isset($config['responsable_cuidados_puntos'])) {
            $puntaje += $config['responsable_cuidados_puntos'];
        }

        return $puntaje;
    }

    /**
     * Calculate score based on age
     */
    protected function calculateEdadScore(FormularioInscripcion $applicant, array $config): float
    {
        $edad = $applicant->postulante_edad ?? 0;

        foreach ($config['rangos'] ?? [] as $rango) {
            $min = $rango['min'] ?? 0;
            $max = $rango['max'] ?? PHP_INT_MAX;

            if ($edad >= $min && $edad <= $max) {
                return $rango['puntos'] ?? 0;
            }
        }

        return 0;
    }

    /**
     * Calculate score based on marital status
     */
    protected function calculateEstadoCivilScore(FormularioInscripcion $applicant, array $config): float
    {
        $estadoCivil = strtolower(trim($applicant->postulante_estado_civil ?? ''));

        // Buscar coincidencia exacta en la configuración
        foreach ($config['valores'] ?? [] as $valor) {
            $estadoConfig = strtolower(trim($valor['estado'] ?? ''));

            if ($estadoCivil === $estadoConfig) {
                return $valor['puntos'] ?? 0;
            }
        }

        // Si no hay coincidencia y hay puntos por defecto
        return $config['puntos_default'] ?? 0;
    }

    /**
     * Recalculate scores for all applicants
     */
    public function recalculateAllScores(): int
    {
        $applicants = FormularioInscripcion::all();
        $count = 0;

        foreach ($applicants as $applicant) {
            $this->calculateScore($applicant);
            $count++;
        }

        return $count;
    }
}
