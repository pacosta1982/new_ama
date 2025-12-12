<?php

namespace App\Http\Controllers;

use App\Models\ConstructionEntity;
use Illuminate\Http\Request;

class ConstructionEntityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entities = ConstructionEntity::orderBy('name')->get();
        return view('construction-entities.index', compact('entities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('construction-entities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:255',
            'cta_cte' => 'nullable|string|max:255',
            'razon_social' => 'nullable|string|max:255',
            'nro_ci' => 'nullable|string|max:255',
            'representante' => 'nullable|string|max:255',
        ]);

        ConstructionEntity::create($validated);

        return redirect()
            ->route('construction-entities.index')
            ->with('success', 'Entidad Constructora creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ConstructionEntity $constructionEntity)
    {
        return view('construction-entities.show', compact('constructionEntity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ConstructionEntity $constructionEntity)
    {
        return view('construction-entities.edit', compact('constructionEntity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ConstructionEntity $constructionEntity)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:255',
            'cta_cte' => 'nullable|string|max:255',
            'razon_social' => 'nullable|string|max:255',
            'nro_ci' => 'nullable|string|max:255',
            'representante' => 'nullable|string|max:255',
        ]);

        $constructionEntity->update($validated);

        return redirect()
            ->route('construction-entities.index')
            ->with('success', 'Entidad Constructora actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ConstructionEntity $constructionEntity)
    {
        $constructionEntity->delete();

        return redirect()
            ->route('construction-entities.index')
            ->with('success', 'Entidad Constructora eliminada correctamente.');
    }
}
