<?php

namespace App\Http\Controllers;

use App\Models\EspecificacionTecnica;
use App\Models\FormularioInscripcion;
use App\Models\Rubro;
use Illuminate\Http\Request;

class EspecificacionTecnicaController extends Controller
{
    /**
     * Display a listing of the resource for an applicant.
     */
    public function index(FormularioInscripcion $applicant)
    {
        $especificaciones = $applicant->especificacionesTecnicas()
            ->with(['rubro.measurementUnit', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('especificaciones-tecnicas.index', compact('applicant', 'especificaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(FormularioInscripcion $applicant)
    {
        $rubros = Rubro::with('measurementUnit')
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view('especificaciones-tecnicas.create', compact('applicant', 'rubros'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, FormularioInscripcion $applicant)
    {
        $validated = $request->validate([
            'rubro_id' => 'required|exists:rubros,id|unique:especificaciones_tecnicas,rubro_id,NULL,id,formulario_id,' . $applicant->id,
            'cantidad' => 'required|numeric|min:0.01',
            'precio_actual' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
        ], [
            'rubro_id.unique' => 'Este rubro ya fue agregado a las especificaciones técnicas de este beneficiario.',
        ]);

        $validated['formulario_id'] = $applicant->id;
        $validated['created_by'] = auth()->id();

        EspecificacionTecnica::create($validated);

        return redirect()
            ->route('especificaciones-tecnicas.index', $applicant)
            ->with('success', 'Especificación técnica agregada correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FormularioInscripcion $applicant, EspecificacionTecnica $especificacion)
    {
        $rubros = Rubro::with('measurementUnit')
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return view('especificaciones-tecnicas.edit', compact('applicant', 'especificacion', 'rubros'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FormularioInscripcion $applicant, EspecificacionTecnica $especificacion)
    {
        $validated = $request->validate([
            'rubro_id' => 'required|exists:rubros,id|unique:especificaciones_tecnicas,rubro_id,' . $especificacion->id . ',id,formulario_id,' . $applicant->id,
            'cantidad' => 'required|numeric|min:0.01',
            'precio_actual' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string',
        ], [
            'rubro_id.unique' => 'Este rubro ya fue agregado a las especificaciones técnicas de este beneficiario.',
        ]);

        $especificacion->update($validated);

        return redirect()
            ->route('especificaciones-tecnicas.index', $applicant)
            ->with('success', 'Especificación técnica actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FormularioInscripcion $applicant, EspecificacionTecnica $especificacion)
    {
        $especificacion->delete();

        return redirect()
            ->route('especificaciones-tecnicas.index', $applicant)
            ->with('success', 'Especificación técnica eliminada correctamente.');
    }
}
