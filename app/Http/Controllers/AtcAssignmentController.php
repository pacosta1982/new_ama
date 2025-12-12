<?php

namespace App\Http\Controllers;

use App\Models\FormularioInscripcion;
use App\Models\ConstructionEntity;
use App\Models\AtcAssignment;
use App\Notifications\AtcAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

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

        // Check if this is a new assignment or an update
        $existingAssignment = AtcAssignment::where('formulario_id', $applicant->id)->first();
        $isNewAssignment = !$existingAssignment ||
                          $existingAssignment->construction_entity_id != $validated['construction_entity_id'];

        // Update or create assignment (only one assignment per applicant)
        $assignment = AtcAssignment::updateOrCreate(
            ['formulario_id' => $applicant->id],
            [
                'construction_entity_id' => $validated['construction_entity_id'],
                'descripcion' => $validated['descripcion'],
                'assigned_by' => $validated['assigned_by'],
            ]
        );

        // Send email notification if it's a new assignment and entity has email
        if ($isNewAssignment) {
            $entity = ConstructionEntity::find($validated['construction_entity_id']);
            if ($entity && $entity->email) {
                try {
                    Notification::route('mail', $entity->email)
                        ->notify(new AtcAssignedNotification($assignment));
                } catch (\Exception $e) {
                    // Log error but don't stop the process
                    \Log::error('Error sending ATC assignment notification: ' . $e->getMessage());
                }
            }
        }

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
