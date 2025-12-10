<?php

namespace App\Http\Controllers;

use App\Models\FormularioInscripcion;
use App\Models\ConstructionEntity;
use App\Models\ScheduledVisit;
use Illuminate\Http\Request;

class ScheduledVisitController extends Controller
{
    /**
     * Show visits for an applicant.
     */
    public function index(FormularioInscripcion $applicant)
    {
        $visits = $applicant->scheduledVisits()
            ->with(['constructionEntity', 'scheduledBy', 'completedBy'])
            ->orderBy('scheduled_date', 'desc')
            ->get();

        return view('scheduled-visits.index', compact('applicant', 'visits'));
    }

    /**
     * Show the form for creating a new visit.
     */
    public function create(FormularioInscripcion $applicant)
    {
        // Get ATC assigned to this applicant, or all entities if no assignment
        if ($applicant->atcAssignment) {
            $entities = collect([$applicant->atcAssignment->constructionEntity]);
        } else {
            $entities = ConstructionEntity::orderBy('name')->get();
        }

        return view('scheduled-visits.create', compact('applicant', 'entities'));
    }

    /**
     * Store a newly created visit.
     */
    public function store(Request $request, FormularioInscripcion $applicant)
    {
        $validated = $request->validate([
            'construction_entity_id' => 'required|exists:construction_entities,id',
            'scheduled_date' => 'required|date|after:now',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['formulario_id'] = $applicant->id;
        $validated['scheduled_by'] = auth()->id();
        $validated['status'] = ScheduledVisit::STATUS_PENDING;

        ScheduledVisit::create($validated);

        return redirect()
            ->route('scheduled-visits.index', $applicant)
            ->with('success', 'Visita calendarizada correctamente.');
    }

    /**
     * Show the form for editing a visit.
     */
    public function edit(FormularioInscripcion $applicant, ScheduledVisit $visit)
    {
        $entities = ConstructionEntity::orderBy('name')->get();

        return view('scheduled-visits.edit', compact('applicant', 'visit', 'entities'));
    }

    /**
     * Update a visit.
     */
    public function update(Request $request, FormularioInscripcion $applicant, ScheduledVisit $visit)
    {
        $validated = $request->validate([
            'construction_entity_id' => 'required|exists:construction_entities,id',
            'scheduled_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
            'purpose' => 'nullable|string',
            'notes' => 'nullable|string',
            'completion_notes' => 'nullable|string',
        ]);

        // If marking as completed, set completion timestamp and user
        if ($validated['status'] === ScheduledVisit::STATUS_COMPLETED && $visit->status !== ScheduledVisit::STATUS_COMPLETED) {
            $validated['completed_at'] = now();
            $validated['completed_by'] = auth()->id();
        }

        $visit->update($validated);

        return redirect()
            ->route('scheduled-visits.index', $applicant)
            ->with('success', 'Visita actualizada correctamente.');
    }

    /**
     * Delete a visit.
     */
    public function destroy(FormularioInscripcion $applicant, ScheduledVisit $visit)
    {
        $visit->delete();

        return redirect()
            ->route('scheduled-visits.index', $applicant)
            ->with('success', 'Visita eliminada correctamente.');
    }

    /**
     * Mark a visit as completed.
     */
    public function complete(Request $request, FormularioInscripcion $applicant, ScheduledVisit $visit)
    {
        $validated = $request->validate([
            'completion_notes' => 'nullable|string',
        ]);

        $visit->update([
            'status' => ScheduledVisit::STATUS_COMPLETED,
            'completed_at' => now(),
            'completed_by' => auth()->id(),
            'completion_notes' => $validated['completion_notes'] ?? null,
        ]);

        return redirect()
            ->route('scheduled-visits.index', $applicant)
            ->with('success', 'Visita marcada como completada.');
    }
}
