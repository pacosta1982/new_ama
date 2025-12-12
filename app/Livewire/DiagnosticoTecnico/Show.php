<?php

namespace App\Livewire\DiagnosticoTecnico;

use App\Models\FormularioInscripcion;
use Livewire\Component;

class Show extends Component
{
    public FormularioInscripcion $applicant;

    public function mount(FormularioInscripcion $applicant)
    {
        $this->applicant = $applicant;

        // Check if diagnosis exists
        if (!$applicant->diagnostico_tecnico) {
            session()->flash('error', 'No hay diagnóstico técnico registrado para este beneficiario.');
            return redirect()->route('applicants.show', $applicant);
        }
    }

    public function render()
    {
        return view('livewire.diagnostico-tecnico.show')
            ->layout('components.layouts.app')
            ->title('Diagnóstico Técnico');
    }
}
