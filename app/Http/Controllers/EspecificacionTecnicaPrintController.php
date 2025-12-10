<?php

namespace App\Http\Controllers;

use App\Models\FormularioInscripcion;
use Illuminate\Http\Request;

class EspecificacionTecnicaPrintController extends Controller
{
    /**
     * Print technical specifications for an applicant.
     */
    public function print(FormularioInscripcion $applicant)
    {
        $especificaciones = $applicant->especificacionesTecnicas()
            ->with(['rubro.measurementUnit', 'creator'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('especificaciones-tecnicas.print', compact('applicant', 'especificaciones'));
    }
}
