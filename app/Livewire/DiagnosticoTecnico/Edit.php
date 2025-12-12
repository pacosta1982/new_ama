<?php

namespace App\Livewire\DiagnosticoTecnico;

use App\Models\FormularioInscripcion;
use Livewire\Component;

class Edit extends Component
{
    public FormularioInscripcion $applicant;
    public $diagnostico_tecnico = '';

    public function mount(FormularioInscripcion $applicant)
    {
        // Check if user has ATC role
        if (!auth()->user()->hasRole('ATC')) {
            abort(403, 'No tienes permisos para editar el diagnóstico técnico.');
        }

        $this->applicant = $applicant;
        $this->diagnostico_tecnico = $applicant->diagnostico_tecnico ?? '';
    }

    public function save()
    {
        // Validate that content is not empty
        if (empty(trim(strip_tags($this->diagnostico_tecnico)))) {
            session()->flash('error', 'El diagnóstico técnico no puede estar vacío.');
            return;
        }

        $this->applicant->update([
            'diagnostico_tecnico' => $this->diagnostico_tecnico,
            'diagnostico_tecnico_fecha' => now(),
        ]);

        session()->flash('status', 'Diagnóstico técnico guardado exitosamente.');

        return redirect()->route('applicants.show', $this->applicant);
    }

    public function render()
    {
        return view('livewire.diagnostico-tecnico.edit')
            ->layout('components.layouts.app')
            ->title($this->applicant->diagnostico_tecnico ? 'Editar Diagnóstico Técnico' : 'Crear Diagnóstico Técnico');
    }
}
