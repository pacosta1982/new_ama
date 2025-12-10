<?php

namespace App\Http\Controllers;

use App\Models\Rubro;
use App\Models\MeasurementUnit;
use Illuminate\Http\Request;

class RubroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rubros = Rubro::with('measurementUnit')
            ->orderBy('name')
            ->get();

        return view('rubros.index', compact('rubros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Only admins can access this
        $measurementUnits = MeasurementUnit::where('active', true)
            ->orderBy('name')
            ->get();

        return view('rubros.create', compact('measurementUnits'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'measurement_unit_id' => 'required|exists:measurement_units,id',
            'precio_unitario' => 'nullable|numeric|min:0',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        Rubro::create($validated);

        return redirect()
            ->route('rubros.index')
            ->with('success', 'Rubro creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rubro $rubro)
    {
        return view('rubros.show', compact('rubro'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rubro $rubro)
    {
        $measurementUnits = MeasurementUnit::where('active', true)
            ->orderBy('name')
            ->get();

        return view('rubros.edit', compact('rubro', 'measurementUnits'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rubro $rubro)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'measurement_unit_id' => 'required|exists:measurement_units,id',
            'precio_unitario' => 'nullable|numeric|min:0',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        $rubro->update($validated);

        return redirect()
            ->route('rubros.index')
            ->with('success', 'Rubro actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rubro $rubro)
    {
        $rubro->delete();

        return redirect()
            ->route('rubros.index')
            ->with('success', 'Rubro eliminado correctamente.');
    }
}
