<?php

use App\Models\FormularioInscripcion;
use App\Models\Estado;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app'), Title('View Applicant')] class extends Component {
    public FormularioInscripcion $applicant;
    public $showEstadoModal = false;
    public $selectedEstadoId = null;

    public function mount(FormularioInscripcion $applicant): void
    {
        $this->applicant = $applicant;
        $this->selectedEstadoId = $applicant->estado_id;
    }

    public function with(): array
    {
        // Get allowed transitions based on current estado
        $allowedEstados = collect();

        if ($this->applicant->estado) {
            // Get estados that can be transitioned to from current estado
            $allowedEstados = $this->applicant->estado->transicionesPermitidas;

            // If current estado is not final, also include the current estado
            if (!$this->applicant->estado->es_final) {
                $allowedEstados = $allowedEstados->push($this->applicant->estado);
            }
        } else {
            // If no estado assigned, show all initial estados
            $allowedEstados = Estado::where('es_inicial', true)->where('activo', true)->get();

            // If no initial estados, show all active estados
            if ($allowedEstados->isEmpty()) {
                $allowedEstados = Estado::where('activo', true)->orderBy('orden')->get();
            }
        }

        return [
            'allowedEstados' => $allowedEstados->sortBy('orden'),
        ];
    }

    public function openEstadoModal(): void
    {
        $this->showEstadoModal = true;
    }

    public function closeEstadoModal(): void
    {
        $this->showEstadoModal = false;
        $this->selectedEstadoId = $this->applicant->estado_id;
    }

    public function changeEstado(): void
    {
        $this->applicant->update([
            'estado_id' => $this->selectedEstadoId,
        ]);

        $this->showEstadoModal = false;

        session()->flash('status', 'Estado updated successfully.');

        // Refresh the component
        $this->applicant = $this->applicant->fresh();
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4">
    @if (session('status'))
        <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('status') }}</p>
        </div>
    @endif

    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Applicant Details</h1>
                @if($applicant->estado)
                    <button
                        wire:click="openEstadoModal"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-1 text-sm font-medium transition-all hover:ring-2 hover:ring-offset-2 cursor-pointer"
                        style="background-color: {{ $applicant->estado->color }}20; color: {{ $applicant->estado->color }}; --tw-ring-color: {{ $applicant->estado->color }}40"
                    >
                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $applicant->estado->color }}"></div>
                        {{ $applicant->estado->nombre }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                @else
                    <button
                        wire:click="openEstadoModal"
                        class="inline-flex items-center gap-2 rounded-md px-3 py-1 text-sm font-medium bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Assign Estado
                    </button>
                @endif
            </div>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Viewing application submitted on {{ $applicant->fecha_envio?->format('F d, Y') ?? 'N/A' }}
            </p>
        </div>
        <div class="flex gap-2">
            <flux:button variant="ghost" href="{{ route('applicants.index') }}" wire:navigate>
                Back to List
            </flux:button>
            <flux:button href="{{ route('applicants.edit', $applicant) }}" wire:navigate>
                Edit Applicant
            </flux:button>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
            <p class="text-sm font-medium text-green-800 dark:text-green-200">
                {{ session('success') }}
            </p>
        </div>
    @endif

    <div class="space-y-6">
        <!-- Applicant Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Applicant Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">CI Number</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_ci ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_fecha_nacimiento?->format('F d, Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Age</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_edad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Civil Status</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_estado_civil ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Nationality</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_nacionalidad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Education Level</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_escolaridad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_telefono ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Alternate Contact</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_contacto_alternativo ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_email ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Profession</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_profesion ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Activity</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_actividad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Income</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->postulante_ingreso ? number_format($applicant->postulante_ingreso, 2) : 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Active RUC</label>
                    <p class="mt-1">
                        @if($applicant->postulante_ruc_activo)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

    <!-- Scoring Information -->
    @if($applicant->score)
    <div class="rounded-xl border border-gray-200 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-950/30 dark:to-indigo-950/30 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Puntaje Total</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">Calculado el {{ $applicant->score->calculado_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-bold text-blue-600 dark:text-blue-400">
                    {{ number_format($applicant->score->puntaje_total, 2) }}
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400">puntos</div>
            </div>
        </div>

        @if(count($applicant->score->detalle_puntajes) > 0)
        <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
            <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Desglose por Criterio</h3>
            <div class="space-y-3">
                @foreach($applicant->score->detalle_puntajes as $detalle)
                <div class="flex items-center justify-between p-3 bg-white dark:bg-zinc-900 rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="flex-1">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $detalle['criterio_nombre'] }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $detalle['puntaje_base'] }} pts × {{ $detalle['peso'] }} (peso)
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                            {{ number_format($detalle['puntaje_ponderado'], 2) }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">pts</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @else
    <div class="rounded-xl border border-gray-200 bg-yellow-50 dark:bg-yellow-950/30 dark:border-gray-700 p-6">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <h3 class="text-sm font-semibold text-yellow-800 dark:text-yellow-200">Puntaje no calculado</h3>
                <p class="text-xs text-yellow-700 dark:text-yellow-300 mt-1">
                    Este postulante aún no tiene un puntaje calculado. Edite el formulario para generar el scoring automáticamente.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Estado Change Modal -->
    @if($showEstadoModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75 transition-opacity" wire:click="closeEstadoModal"></div>

                <!-- Modal panel -->
                <div class="relative inline-block align-bottom bg-white dark:bg-zinc-900 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-10">
                    <div class="bg-white dark:bg-zinc-900 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900 dark:text-white mb-4" id="modal-title">
                                    Change Estado
                                </h3>

                                <div class="mt-4">
                                    @if($applicant->estado)
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                            Current estado: <span class="font-medium" style="color: {{ $applicant->estado->color }}">{{ $applicant->estado->nombre }}</span>
                                        </p>
                                    @endif

                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Select New Estado
                                    </label>

                                    <div class="space-y-2 max-h-96 overflow-y-auto">
                                        @forelse($allowedEstados as $estado)
                                            <label class="flex items-center p-3 border-2 rounded-lg cursor-pointer transition-all {{ $selectedEstadoId === $estado->id ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-neutral-300 dark:border-neutral-600 hover:border-neutral-400 dark:hover:border-neutral-500' }}">
                                                <input
                                                    type="radio"
                                                    wire:model.live="selectedEstadoId"
                                                    value="{{ $estado->id }}"
                                                    class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 focus:ring-blue-500 focus:ring-2"
                                                />
                                                <div class="ml-3 flex items-center gap-2 flex-1">
                                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $estado->color }}"></div>
                                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $estado->nombre }}</span>
                                                    @if($estado->es_final)
                                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Final</span>
                                                    @endif
                                                    @if($estado->id === $applicant->estado_id)
                                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">Current</span>
                                                    @endif
                                                </div>
                                            </label>
                                        @empty
                                            <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">
                                                No estado transitions available from current estado.
                                            </p>
                                        @endforelse
                                    </div>

                                    @if($applicant->estado && $applicant->estado->es_final)
                                        <div class="mt-4 p-3 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                                            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                                <strong>Note:</strong> Current estado is marked as final. Transitions from final estados are not recommended.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 dark:bg-zinc-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button
                            type="button"
                            wire:click="changeEstado"
                            class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed"
                            {{ count($allowedEstados) === 0 ? 'disabled' : '' }}
                        >
                            Change Estado
                        </button>
                        <button
                            type="button"
                            wire:click="closeEstadoModal"
                            class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-zinc-900 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

        <!-- Property Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Property Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_direccion ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Neighborhood</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_barrio ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Municipality</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_municipio ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Property Registry</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_finca_matricula ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Padron Number</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_padron ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Previous Subsidy</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_subsidio_anterior ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Property Title</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_titulo_propiedad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment Receipt</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_comprobante_pago ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Other Document</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_otro_documento ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">ANDE Connection</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->inmueble_conexion_ande ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Spouse Information -->
        @if($applicant->pareja_nombre)
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Spouse Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_nombre ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">CI Number</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_ci ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_fecha_nacimiento?->format('F d, Y') ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Age</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_edad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Civil Status</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_estado_civil ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Nationality</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_nacionalidad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Education Level</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_escolaridad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Phone</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_telefono ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_email ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Profession</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_profesion ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Activity</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_actividad ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Income</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->pareja_ingreso ? number_format($applicant->pareja_ingreso, 2) : 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Active RUC</label>
                    <p class="mt-1">
                        @if($applicant->pareja_ruc_activo)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Previous Subsidy</label>
                    <p class="mt-1">
                        @if($applicant->pareja_subsidio_anterior)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Commitment Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Commitment Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Savings Commitment</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->compromiso_ahorro ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Cooperative</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->compromiso_cooperativa ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <!-- Health Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Health Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Disability</label>
                    <p class="mt-1">
                        @if($applicant->salud_discapacidad)
                            <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 dark:bg-yellow-500/10 dark:text-yellow-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
                @if($applicant->salud_discapacidad)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Type of Disability</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->salud_tipo_discapacidad ?? 'N/A' }}</p>
                </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Pregnancy</label>
                    <p class="mt-1">
                        @if($applicant->salud_embarazo)
                            <span class="inline-flex items-center rounded-md bg-pink-50 px-2 py-1 text-xs font-medium text-pink-700 dark:bg-pink-500/10 dark:text-pink-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
                @if($applicant->salud_embarazo)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Gestation Period</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->salud_gestacion ?? 'N/A' }}</p>
                </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Chronic Illness</label>
                    <p class="mt-1">
                        @if($applicant->salud_enfermedad)
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
                @if($applicant->salud_enfermedad)
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Illness Description</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->salud_enfermedad_descripcion ?? 'N/A' }}</p>
                </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Responsible for Care</label>
                    <p class="mt-1">
                        @if($applicant->salud_responsable_cuidados)
                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 dark:bg-blue-500/10 dark:text-blue-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Affects Activities</label>
                    <p class="mt-1">
                        @if($applicant->salud_afecta_actividades)
                            <span class="inline-flex items-center rounded-md bg-orange-50 px-2 py-1 text-xs font-medium text-orange-700 dark:bg-orange-500/10 dark:text-orange-400">Yes</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 dark:bg-gray-400/10 dark:text-gray-400">No</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Identity Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Identity Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Ethnic Group</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->identidad_grupo_etnico ?? 'N/A' }}</p>
                </div>
                @if($applicant->identidad_grupo_etnico_otro)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Other Ethnic Group</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->identidad_grupo_etnico_otro }}</p>
                </div>
                @endif
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->identidad_genero ?? 'N/A' }}</p>
                </div>
                @if($applicant->identidad_genero_otro)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Other Gender</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->identidad_genero_otro }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Documents -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Required Documents</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">ID Card</label>
                    <p class="mt-1">
                        @if($applicant->doc_cedula)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Provided</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Missing</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Title Document</label>
                    <p class="mt-1">
                        @if($applicant->doc_titulo)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Provided</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Missing</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Income Proof</label>
                    <p class="mt-1">
                        @if($applicant->doc_comprobante_ingreso)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Provided</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Missing</span>
                        @endif
                    </p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Social Documents</label>
                    <p class="mt-1">
                        @if($applicant->doc_sociales)
                            <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Provided</span>
                        @else
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Missing</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Family Group -->
        @if($applicant->grupoFamiliar->count() > 0)
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Family Group</h2>
            <div class="overflow-x-auto">
                <table class="w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                    <thead class="bg-neutral-50 dark:bg-zinc-800">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Name
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                CI
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Age
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Relationship
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Education
                            </th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                Occupation
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @foreach($applicant->grupoFamiliar as $member)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-zinc-800 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                {{ $member->nombre ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $member->ci ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $member->edad ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $member->parentesco ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $member->escolaridad ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $member->ocupacion ?? '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Improvements and Observations -->
        @if($applicant->mejoras || $applicant->observaciones)
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Additional Information</h2>
            <div class="grid grid-cols-1 gap-4">
                @if($applicant->mejoras)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Improvements</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->mejoras }}</p>
                </div>
                @endif
                @if($applicant->observaciones)
                <div>
                    <label class="text-sm font-medium text-gray-500 dark:text-gray-400">Observations</label>
                    <p class="mt-1 text-gray-900 dark:text-white">{{ $applicant->observaciones }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ATC Assignment Information -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Entidad Constructora Asignada (ATC)</h2>
                <a
                    href="{{ route('atc-assignments.edit', $applicant) }}"
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    {{ $applicant->atcAssignment ? 'Cambiar ATC' : 'Asignar ATC' }}
                </a>
            </div>

            @if($applicant->atcAssignment)
                <div class="space-y-3">
                    <div class="flex items-start p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                        <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-sm font-semibold text-green-900 dark:text-green-200 mb-2">
                                {{ $applicant->atcAssignment->constructionEntity->name }}
                            </h3>
                            <dl class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-green-800 dark:text-green-300">
                                @if($applicant->atcAssignment->constructionEntity->razon_social)
                                    <div>
                                        <dt class="font-medium inline">Razón Social:</dt>
                                        <dd class="inline ml-1">{{ $applicant->atcAssignment->constructionEntity->razon_social }}</dd>
                                    </div>
                                @endif
                                @if($applicant->atcAssignment->constructionEntity->representante)
                                    <div>
                                        <dt class="font-medium inline">Representante:</dt>
                                        <dd class="inline ml-1">{{ $applicant->atcAssignment->constructionEntity->representante }}</dd>
                                    </div>
                                @endif
                                @if($applicant->atcAssignment->constructionEntity->bank_name)
                                    <div>
                                        <dt class="font-medium inline">Banco:</dt>
                                        <dd class="inline ml-1">{{ $applicant->atcAssignment->constructionEntity->bank_name }}</dd>
                                    </div>
                                @endif
                                @if($applicant->atcAssignment->constructionEntity->cta_cte)
                                    <div>
                                        <dt class="font-medium inline">Cuenta:</dt>
                                        <dd class="inline ml-1">{{ $applicant->atcAssignment->constructionEntity->cta_cte }}</dd>
                                    </div>
                                @endif
                            </dl>
                            @if($applicant->atcAssignment->descripcion)
                                <div class="mt-3 p-3 bg-white dark:bg-zinc-800 rounded border border-green-200 dark:border-green-800">
                                    <p class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Descripción / Observaciones:</p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $applicant->atcAssignment->descripcion }}</p>
                                </div>
                            @endif
                            <div class="mt-3 pt-3 border-t border-green-200 dark:border-green-800 text-xs text-green-700 dark:text-green-400">
                                <p>
                                    Asignado por <strong>{{ $applicant->atcAssignment->assignedBy->name ?? 'Desconocido' }}</strong>
                                    el {{ $applicant->atcAssignment->created_at->format('d/m/Y') }} a las {{ $applicant->atcAssignment->created_at->format('H:i') }}
                                </p>
                                @if($applicant->atcAssignment->updated_at != $applicant->atcAssignment->created_at)
                                    <p class="mt-1">
                                        Última modificación: {{ $applicant->atcAssignment->updated_at->format('d/m/Y H:i') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex items-start p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            No hay entidad constructora asignada
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Haz clic en "Asignar ATC" para asignar una entidad constructora a este beneficiario
                        </p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Technical Specifications -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Especificaciones Técnicas</h2>
                <a
                    href="{{ route('especificaciones-tecnicas.index', $applicant) }}"
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    {{ $applicant->especificacionesTecnicas()->count() > 0 ? 'Ver Especificaciones (' . $applicant->especificacionesTecnicas()->count() . ')' : 'Agregar Especificaciones' }}
                </a>
            </div>

            @if($applicant->especificacionesTecnicas()->count() > 0)
                @php
                    $especificaciones = $applicant->especificacionesTecnicas()->with(['rubro.measurementUnit'])->latest()->take(5)->get();
                    $totalGeneral = $especificaciones->sum('costo_total');
                @endphp
                <div class="space-y-3">
                    @foreach($especificaciones as $esp)
                        <div class="flex items-start p-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-zinc-800">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $esp->rubro->name }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    <div>
                                        <strong>Cantidad:</strong> {{ number_format($esp->cantidad, 2) }} {{ $esp->rubro->measurementUnit->symbol }}
                                    </div>
                                    <div>
                                        <strong>Precio Actual:</strong> ₲ {{ number_format($esp->precio_actual, 2) }}
                                    </div>
                                    @if($esp->rubro->precio_unitario)
                                        <div>
                                            <strong>Precio Rubro:</strong> ₲ {{ number_format($esp->rubro->precio_unitario, 2) }}
                                        </div>
                                    @endif
                                    <div>
                                        <strong>Total:</strong> ₲ {{ number_format($esp->costo_total, 2) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="text-sm font-semibold text-blue-900 dark:text-blue-200">
                            Total (últimas 5): ₲ {{ number_format($totalGeneral, 2) }}
                        </div>
                    </div>
                </div>
                @if($applicant->especificacionesTecnicas()->count() > 5)
                    <div class="mt-4 text-center">
                        <a href="{{ route('especificaciones-tecnicas.index', $applicant) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                            Ver todas las especificaciones ({{ $applicant->especificacionesTecnicas()->count() }})
                        </a>
                    </div>
                @endif
            @else
                <div class="flex items-start p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            No hay especificaciones técnicas
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            Haz clic en "Agregar Especificaciones" para definir los rubros de la obra
                        </p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Scheduled Visits -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Visitas Programadas</h2>
                @if($applicant->atcAssignment)
                    <a
                        href="{{ route('scheduled-visits.create', $applicant) }}"
                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                    >
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Calendarizar Visita
                    </a>
                @endif
            </div>

            @if($applicant->scheduledVisits()->count() > 0)
                <div class="space-y-3">
                    @foreach($applicant->scheduledVisits()->orderBy('scheduled_date', 'desc')->take(5)->get() as $visit)
                        <div class="flex items-start p-4 rounded-lg border
                            @if($visit->status === 'completed') bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800
                            @elseif($visit->status === 'cancelled') bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700
                            @else bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 @endif
                        ">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-1 text-xs font-medium rounded
                                        @if($visit->status === 'completed') bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200
                                        @elseif($visit->status === 'cancelled') bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200
                                        @else bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-200 @endif
                                    ">
                                        {{ \App\Models\ScheduledVisit::STATUSES[$visit->status] ?? $visit->status }}
                                    </span>
                                    <span class="text-sm font-semibold
                                        @if($visit->status === 'completed') text-green-900 dark:text-green-200
                                        @elseif($visit->status === 'cancelled') text-gray-900 dark:text-gray-200
                                        @else text-blue-900 dark:text-blue-200 @endif
                                    ">
                                        {{ $visit->scheduled_date->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                <p class="text-sm
                                    @if($visit->status === 'completed') text-green-800 dark:text-green-300
                                    @elseif($visit->status === 'cancelled') text-gray-800 dark:text-gray-300
                                    @else text-blue-800 dark:text-blue-300 @endif
                                ">
                                    <strong>ATC:</strong> {{ $visit->constructionEntity->name }}
                                </p>
                                @if($visit->purpose)
                                    <p class="text-xs mt-1
                                        @if($visit->status === 'completed') text-green-700 dark:text-green-400
                                        @elseif($visit->status === 'cancelled') text-gray-700 dark:text-gray-400
                                        @else text-blue-700 dark:text-blue-400 @endif
                                    ">
                                        <strong>Propósito:</strong> {{ $visit->purpose }}
                                    </p>
                                @endif
                                @if($visit->status === 'completed' && $visit->completion_notes)
                                    <p class="text-xs mt-1 text-green-700 dark:text-green-400">
                                        <strong>Notas:</strong> {{ $visit->completion_notes }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($applicant->scheduledVisits()->count() > 5)
                    <div class="mt-4 text-center">
                        <a href="{{ route('scheduled-visits.index', $applicant) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                            Ver todas las visitas ({{ $applicant->scheduledVisits()->count() }})
                        </a>
                    </div>
                @endif
            @else
                @if($applicant->atcAssignment)
                    <div class="flex items-start p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                        <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                No hay visitas programadas
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                Haz clic en "Calendarizar Visita" para programar una visita de la ATC asignada
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex items-start p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                        <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-yellow-900 dark:text-yellow-200">
                                Debe asignar una ATC primero
                            </p>
                            <p class="text-xs text-yellow-800 dark:text-yellow-300 mt-1">
                                Para calendarizar visitas, primero asigna una Entidad Constructora a este beneficiario
                            </p>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <!-- Diagnostico Tecnico Section -->
        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Diagnóstico Técnico</h2>
                @if(auth()->user()->hasRole('ATC'))
                    <div class="flex gap-2">
                        @if($applicant->diagnostico_tecnico)
                            <a
                                href="{{ route('diagnostico-tecnico.show', $applicant) }}"
                                class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 bg-green-50 dark:bg-green-900/20 hover:bg-green-100 dark:hover:bg-green-900/30 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Ver Diagnóstico
                            </a>
                        @endif
                        <a
                            href="{{ route('diagnostico-tecnico.edit', $applicant) }}"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                        >
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            {{ $applicant->diagnostico_tecnico ? 'Editar' : 'Crear' }} Diagnóstico
                        </a>
                    </div>
                @endif
            </div>

            @if($applicant->diagnostico_tecnico)
                <div class="flex items-start p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-200 dark:border-green-800">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-green-900 dark:text-green-200">
                                Diagnóstico Técnico Completado
                            </p>
                            @if($applicant->diagnostico_tecnico_fecha)
                                <span class="text-xs text-green-600 dark:text-green-400">
                                    {{ $applicant->diagnostico_tecnico_fecha->format('d/m/Y H:i') }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-green-700 dark:text-green-300 mt-1">
                            El diagnóstico técnico ha sido registrado. Haz clic en "Ver Diagnóstico" para visualizarlo o "Editar Diagnóstico" para modificarlo.
                        </p>
                    </div>
                </div>
            @else
                <div class="flex items-start p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            No hay diagnóstico técnico registrado
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            @if(auth()->user()->hasRole('ATC'))
                                Haz clic en "Crear Diagnóstico" para redactar el diagnóstico técnico del beneficiario
                            @else
                                El diagnóstico técnico será agregado por el personal de ATC
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
