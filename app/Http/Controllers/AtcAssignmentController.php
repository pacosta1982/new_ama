<?php

namespace App\Http\Controllers;

use App\Models\FormularioInscripcion;
use App\Models\ConstructionEntity;
use App\Models\AtcAssignment;
use Illuminate\Http\Request;

class AtcAssignmentController extends Controller
{
    /**
     * Show the form for assigning ATC to an applicant.
     */
    public function edit(FormularioInscripcion $applicant)
    {
        $entities = ConstructionEntity::orderBy('name')->get();
        $currentAssignment = $applicant->atcAssignment;

        return view('atc-assignments.edit', compact('applicant', 'entities', 'currentAssignment'));
    }

    /**
     * Store or update the ATC assignment for an applicant.
     */
    public function update(Request $request, FormularioInscripcion $applicant)
    {
        $validated = $request->validate([
            'construction_entity_id' => 'required|exists:construction_entities,id',
            'descripcion' => 'nullable|string',
        ]);

        $validated['assigned_by'] = auth()->id();

        // Update or create assignment (only one assignment per applicant)
        AtcAssignment::updateOrCreate(
            ['formulario_id' => $applicant->id],
            [
                'construction_entity_id' => $validated['construction_entity_id'],
                'descripcion' => $validated['descripcion'],
                'assigned_by' => $validated['assigned_by'],
            ]
        );

        return redirect()
            ->route('applicants.show', $applicant)
            ->with('success', 'ATC asignado correctamente al beneficiario.');
    }

    /**
     * Remove the ATC assignment from an applicant.
     */
    public function destroy(FormularioInscripcion $applicant)
    {
        $applicant->atcAssignment()?->delete();

        return redirect()
            ->route('applicants.show', $applicant)
            ->with('success', 'Asignación de ATC eliminada correctamente.');
    }
}
