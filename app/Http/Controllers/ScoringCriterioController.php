<?php

namespace App\Http\Controllers;

use App\Models\ScoringCriterio;
use App\Services\ScoringService;
use Illuminate\Http\Request;

class ScoringCriterioController extends Controller
{
    protected $scoringService;

    public function __construct(ScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $criterios = ScoringCriterio::orderBy('orden')->get();
        return view('scoring.index', compact('criterios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipos = ScoringCriterio::TIPOS;
        return view('scoring.create', compact('tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|string',
            'configuracion' => 'required|json',
            'peso' => 'required|integer|min:1',
            'orden' => 'required|integer',
        ]);

        $validated['configuracion'] = json_decode($validated['configuracion'], true);
        $validated['activo'] = $request->has('activo');

        ScoringCriterio::create($validated);

        return redirect()->route('scoring.index')
            ->with('success', 'Criterio creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ScoringCriterio $scoring)
    {
        return view('scoring.show', compact('scoring'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ScoringCriterio $scoring)
    {
        $tipos = ScoringCriterio::TIPOS;
        return view('scoring.edit', compact('scoring', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ScoringCriterio $scoring)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|string',
            'configuracion' => 'required|json',
            'peso' => 'required|integer|min:1',
            'orden' => 'required|integer',
        ]);

        $validated['configuracion'] = json_decode($validated['configuracion'], true);
        $validated['activo'] = $request->has('activo');

        $scoring->update($validated);

        return redirect()->route('scoring.index')
            ->with('success', 'Criterio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScoringCriterio $scoring)
    {
        $scoring->delete();

        return redirect()->route('scoring.index')
            ->with('success', 'Criterio eliminado exitosamente.');
    }

    /**
     * Recalculate all applicant scores
     */
    public function recalculate()
    {
        $count = $this->scoringService->recalculateAllScores();

        return redirect()->route('scoring.index')
            ->with('success', "Se recalcularon {$count} puntajes exitosamente.");
    }

    /**
     * Toggle the active status of a criterion
     */
    public function toggleActive(ScoringCriterio $scoring)
    {
        $scoring->update(['activo' => !$scoring->activo]);

        return redirect()->route('scoring.index')
            ->with('success', 'Estado del criterio actualizado exitosamente.');
    }
}
