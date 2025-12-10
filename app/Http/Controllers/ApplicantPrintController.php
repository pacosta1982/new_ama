<?php

namespace App\Http\Controllers;

use App\Models\FormularioInscripcion;
use Illuminate\Http\Request;

class ApplicantPrintController extends Controller
{
    public function print(Request $request)
    {
        $sortBy = $request->get('sortBy', 'fecha_envio');
        $sortDirection = $request->get('sortDirection', 'desc');
        $search = $request->get('search', '');

        $query = FormularioInscripcion::query();

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('postulante_nombre', 'like', '%' . $search . '%')
                  ->orWhere('postulante_ci', 'like', '%' . $search . '%')
                  ->orWhere('postulante_email', 'like', '%' . $search . '%')
                  ->orWhere('inmueble_municipio', 'like', '%' . $search . '%');
            });
        }

        // Apply sorting
        if ($sortBy === 'score') {
            $query->leftJoin('applicant_scores', 'formulario_inscripcion.id', '=', 'applicant_scores.formulario_id')
                  ->select('formulario_inscripcion.*', 'applicant_scores.puntaje_total')
                  ->orderBy('applicant_scores.puntaje_total', $sortDirection);
        } else {
            $query->orderBy('fecha_envio', $sortDirection);
        }

        $applicants = $query->get();

        return view('applicants.print', [
            'applicants' => $applicants,
            'sortBy' => $sortBy,
            'sortDirection' => $sortDirection,
            'generatedAt' => now(),
        ]);
    }
}
