<?php

use App\Models\FormularioInscripcion;
use App\Services\ScoringService;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app'), Title('Edit Applicant')] class extends Component {
    public FormularioInscripcion $applicant;

    // Postulante fields
    public $postulante_nombre = '';
    public $postulante_ci = '';
    public $postulante_fecha_nacimiento = '';
    public $postulante_estado_civil = '';
    public $postulante_edad = '';
    public $postulante_nacionalidad = '';
    public $postulante_escolaridad = '';
    public $postulante_telefono = '';
    public $postulante_contacto_alternativo = '';
    public $postulante_email = '';
    public $postulante_profesion = '';
    public $postulante_actividad = '';
    public $postulante_ingreso = '';
    public $postulante_ruc_activo = false;

    // Inmueble fields
    public $inmueble_titulo_propiedad = '';
    public $inmueble_comprobante_pago = '';
    public $inmueble_otro_documento = '';
    public $inmueble_conexion_ande = '';
    public $inmueble_finca_matricula = '';
    public $inmueble_direccion = '';
    public $inmueble_barrio = '';
    public $inmueble_municipio = '';
    public $inmueble_padron = '';
    public $inmueble_subsidio_anterior = '';

    // Pareja fields
    public $pareja_nombre = '';
    public $pareja_ci = '';
    public $pareja_fecha_nacimiento = '';
    public $pareja_estado_civil = '';
    public $pareja_edad = '';
    public $pareja_nacionalidad = '';
    public $pareja_escolaridad = '';
    public $pareja_telefono = '';
    public $pareja_email = '';
    public $pareja_profesion = '';
    public $pareja_actividad = '';
    public $pareja_ingreso = '';
    public $pareja_ruc_activo = false;
    public $pareja_subsidio_anterior = false;

    // Compromiso fields
    public $compromiso_ahorro = '';
    public $compromiso_cooperativa = '';

    // Salud fields
    public $salud_discapacidad = false;
    public $salud_tipo_discapacidad = '';
    public $salud_embarazo = false;
    public $salud_gestacion = '';
    public $salud_enfermedad = false;
    public $salud_enfermedad_descripcion = '';
    public $salud_responsable_cuidados = false;
    public $salud_afecta_actividades = false;

    // Identidad fields
    public $identidad_grupo_etnico = '';
    public $identidad_grupo_etnico_otro = '';
    public $identidad_genero = '';
    public $identidad_genero_otro = '';

    // Documentos fields
    public $doc_cedula = false;
    public $doc_titulo = false;
    public $doc_comprobante_ingreso = false;
    public $doc_sociales = false;

    // Additional fields
    public $mejoras = '';
    public $observaciones = '';

    public function mount(FormularioInscripcion $applicant): void
    {
        $this->applicant = $applicant;

        // Populate all fields from the model
        foreach ($applicant->getFillable() as $field) {
            if ($field === 'fecha_envio') continue;
            if (property_exists($this, $field)) {
                $this->$field = $applicant->$field;
            }
        }
    }

    public function updateApplicant(): void
    {
        $validated = $this->validate([
            'postulante_nombre' => ['required', 'string', 'max:255'],
            'postulante_ci' => ['required', 'string', 'max:20', Rule::unique('formulario_inscripcion', 'postulante_ci')->ignore($this->applicant->id)],
            'postulante_fecha_nacimiento' => ['nullable', 'date'],
            'postulante_estado_civil' => ['nullable', 'string', 'max:50'],
            'postulante_edad' => ['nullable', 'integer', 'min:0', 'max:120'],
            'postulante_nacionalidad' => ['nullable', 'string', 'max:100'],
            'postulante_escolaridad' => ['nullable', 'string', 'max:100'],
            'postulante_telefono' => ['nullable', 'string', 'max:20'],
            'postulante_contacto_alternativo' => ['nullable', 'string', 'max:20'],
            'postulante_email' => ['nullable', 'email', 'max:255', Rule::unique('formulario_inscripcion', 'postulante_email')->ignore($this->applicant->id)],
            'postulante_profesion' => ['nullable', 'string', 'max:100'],
            'postulante_actividad' => ['nullable', 'string', 'max:100'],
            'postulante_ingreso' => ['nullable', 'numeric', 'min:0'],
            'postulante_ruc_activo' => ['boolean'],

            'inmueble_titulo_propiedad' => ['nullable', 'string', 'max:255'],
            'inmueble_comprobante_pago' => ['nullable', 'string', 'max:255'],
            'inmueble_otro_documento' => ['nullable', 'string', 'max:255'],
            'inmueble_conexion_ande' => ['nullable', 'string', 'max:255'],
            'inmueble_finca_matricula' => ['nullable', 'string', 'max:255'],
            'inmueble_direccion' => ['nullable', 'string', 'max:500'],
            'inmueble_barrio' => ['nullable', 'string', 'max:255'],
            'inmueble_municipio' => ['nullable', 'string', 'max:255'],
            'inmueble_padron' => ['nullable', 'string', 'max:255'],
            'inmueble_subsidio_anterior' => ['nullable', 'string', 'max:255'],

            'pareja_nombre' => ['nullable', 'string', 'max:255'],
            'pareja_ci' => ['nullable', 'string', 'max:20'],
            'pareja_fecha_nacimiento' => ['nullable', 'date'],
            'pareja_estado_civil' => ['nullable', 'string', 'max:50'],
            'pareja_edad' => ['nullable', 'integer', 'min:0', 'max:120'],
            'pareja_nacionalidad' => ['nullable', 'string', 'max:100'],
            'pareja_escolaridad' => ['nullable', 'string', 'max:100'],
            'pareja_telefono' => ['nullable', 'string', 'max:20'],
            'pareja_email' => ['nullable', 'email', 'max:255'],
            'pareja_profesion' => ['nullable', 'string', 'max:100'],
            'pareja_actividad' => ['nullable', 'string', 'max:100'],
            'pareja_ingreso' => ['nullable', 'numeric', 'min:0'],
            'pareja_ruc_activo' => ['boolean'],
            'pareja_subsidio_anterior' => ['boolean'],

            'compromiso_ahorro' => ['nullable', 'string', 'max:255'],
            'compromiso_cooperativa' => ['nullable', 'string', 'max:255'],

            'salud_discapacidad' => ['boolean'],
            'salud_tipo_discapacidad' => ['nullable', 'string', 'max:255'],
            'salud_embarazo' => ['boolean'],
            'salud_gestacion' => ['nullable', 'string', 'max:50'],
            'salud_enfermedad' => ['boolean'],
            'salud_enfermedad_descripcion' => ['nullable', 'string', 'max:500'],
            'salud_responsable_cuidados' => ['boolean'],
            'salud_afecta_actividades' => ['boolean'],

            'identidad_grupo_etnico' => ['nullable', 'string', 'max:100'],
            'identidad_grupo_etnico_otro' => ['nullable', 'string', 'max:100'],
            'identidad_genero' => ['nullable', 'string', 'max:50'],
            'identidad_genero_otro' => ['nullable', 'string', 'max:50'],

            'doc_cedula' => ['boolean'],
            'doc_titulo' => ['boolean'],
            'doc_comprobante_ingreso' => ['boolean'],
            'doc_sociales' => ['boolean'],

            'mejoras' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
        ]);

        $this->applicant->update($validated);

        // Recalcular el scoring automáticamente
        $scoringService = app(ScoringService::class);
        $scoringService->calculateScore($this->applicant);

        session()->flash('status', 'Applicant updated successfully.');

        $this->redirect(route('applicants.index'), navigate: true);
    }

    public function cancel(): void
    {
        $this->redirect(route('applicants.index'), navigate: true);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Edit Applicant</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update applicant information</p>
        </div>
    </div>

    <form wire:submit="updateApplicant" class="space-y-6">
        <!-- Applicant Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Applicant Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="postulante_nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Full Name *
                    </label>
                    <input type="text" id="postulante_nombre" wire:model="postulante_nombre" required
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_nombre') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_ci" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        CI Number *
                    </label>
                    <input type="text" id="postulante_ci" wire:model="postulante_ci" required
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_ci') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_fecha_nacimiento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date of Birth
                    </label>
                    <input type="date" id="postulante_fecha_nacimiento" wire:model="postulante_fecha_nacimiento"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_fecha_nacimiento') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_edad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Age
                    </label>
                    <input type="number" id="postulante_edad" wire:model="postulante_edad" min="0" max="120"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_edad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_estado_civil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Civil Status
                    </label>
                    <input type="text" id="postulante_estado_civil" wire:model="postulante_estado_civil"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_estado_civil') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_nacionalidad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nationality
                    </label>
                    <input type="text" id="postulante_nacionalidad" wire:model="postulante_nacionalidad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_nacionalidad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_escolaridad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Education Level
                    </label>
                    <input type="text" id="postulante_escolaridad" wire:model="postulante_escolaridad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_escolaridad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_telefono" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Phone
                    </label>
                    <input type="text" id="postulante_telefono" wire:model="postulante_telefono"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_telefono') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_contacto_alternativo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Alternate Contact
                    </label>
                    <input type="text" id="postulante_contacto_alternativo" wire:model="postulante_contacto_alternativo"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_contacto_alternativo') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input type="email" id="postulante_email" wire:model="postulante_email"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_email') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_profesion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Profession
                    </label>
                    <input type="text" id="postulante_profesion" wire:model="postulante_profesion"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_profesion') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_actividad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Activity
                    </label>
                    <input type="text" id="postulante_actividad" wire:model="postulante_actividad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_actividad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="postulante_ingreso" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Income
                    </label>
                    <input type="number" step="0.01" id="postulante_ingreso" wire:model="postulante_ingreso"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('postulante_ingreso') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="postulante_ruc_activo"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Active RUC</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Property Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Property Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="inmueble_direccion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Address
                    </label>
                    <input type="text" id="inmueble_direccion" wire:model="inmueble_direccion"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_direccion') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_barrio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Neighborhood
                    </label>
                    <input type="text" id="inmueble_barrio" wire:model="inmueble_barrio"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_barrio') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_municipio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Municipality
                    </label>
                    <input type="text" id="inmueble_municipio" wire:model="inmueble_municipio"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_municipio') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_finca_matricula" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Property Registry
                    </label>
                    <input type="text" id="inmueble_finca_matricula" wire:model="inmueble_finca_matricula"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_finca_matricula') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_padron" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Padron Number
                    </label>
                    <input type="text" id="inmueble_padron" wire:model="inmueble_padron"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_padron') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_subsidio_anterior" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Previous Subsidy
                    </label>
                    <input type="text" id="inmueble_subsidio_anterior" wire:model="inmueble_subsidio_anterior"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_subsidio_anterior') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_titulo_propiedad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Property Title
                    </label>
                    <input type="text" id="inmueble_titulo_propiedad" wire:model="inmueble_titulo_propiedad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_titulo_propiedad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_comprobante_pago" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Payment Receipt
                    </label>
                    <input type="text" id="inmueble_comprobante_pago" wire:model="inmueble_comprobante_pago"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_comprobante_pago') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_otro_documento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Other Document
                    </label>
                    <input type="text" id="inmueble_otro_documento" wire:model="inmueble_otro_documento"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_otro_documento') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="inmueble_conexion_ande" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        ANDE Connection
                    </label>
                    <input type="text" id="inmueble_conexion_ande" wire:model="inmueble_conexion_ande"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('inmueble_conexion_ande') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Spouse Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Spouse Information (Optional)</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="pareja_nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Full Name
                    </label>
                    <input type="text" id="pareja_nombre" wire:model="pareja_nombre"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_nombre') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_ci" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        CI Number
                    </label>
                    <input type="text" id="pareja_ci" wire:model="pareja_ci"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_ci') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_fecha_nacimiento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Date of Birth
                    </label>
                    <input type="date" id="pareja_fecha_nacimiento" wire:model="pareja_fecha_nacimiento"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_fecha_nacimiento') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_edad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Age
                    </label>
                    <input type="number" id="pareja_edad" wire:model="pareja_edad" min="0" max="120"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_edad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_estado_civil" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Civil Status
                    </label>
                    <input type="text" id="pareja_estado_civil" wire:model="pareja_estado_civil"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_estado_civil') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_nacionalidad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nationality
                    </label>
                    <input type="text" id="pareja_nacionalidad" wire:model="pareja_nacionalidad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_nacionalidad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_escolaridad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Education Level
                    </label>
                    <input type="text" id="pareja_escolaridad" wire:model="pareja_escolaridad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_escolaridad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_telefono" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Phone
                    </label>
                    <input type="text" id="pareja_telefono" wire:model="pareja_telefono"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_telefono') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email
                    </label>
                    <input type="email" id="pareja_email" wire:model="pareja_email"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_email') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_profesion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Profession
                    </label>
                    <input type="text" id="pareja_profesion" wire:model="pareja_profesion"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_profesion') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_actividad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Activity
                    </label>
                    <input type="text" id="pareja_actividad" wire:model="pareja_actividad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_actividad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pareja_ingreso" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Income
                    </label>
                    <input type="number" step="0.01" id="pareja_ingreso" wire:model="pareja_ingreso"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('pareja_ingreso') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="pareja_ruc_activo"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Active RUC</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="pareja_subsidio_anterior"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Previous Subsidy</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Commitment Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Commitment Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="compromiso_ahorro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Savings Commitment
                    </label>
                    <input type="text" id="compromiso_ahorro" wire:model="compromiso_ahorro"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('compromiso_ahorro') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="compromiso_cooperativa" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Cooperative
                    </label>
                    <input type="text" id="compromiso_cooperativa" wire:model="compromiso_cooperativa"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('compromiso_cooperativa') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Health Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Health Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="salud_discapacidad"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Has Disability</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label for="salud_tipo_discapacidad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Type of Disability
                    </label>
                    <input type="text" id="salud_tipo_discapacidad" wire:model="salud_tipo_discapacidad"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('salud_tipo_discapacidad') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="salud_embarazo"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pregnancy</span>
                    </label>
                </div>

                <div>
                    <label for="salud_gestacion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gestation Period
                    </label>
                    <input type="text" id="salud_gestacion" wire:model="salud_gestacion"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('salud_gestacion') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="salud_enfermedad"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Chronic Illness</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <label for="salud_enfermedad_descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Illness Description
                    </label>
                    <input type="text" id="salud_enfermedad_descripcion" wire:model="salud_enfermedad_descripcion"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('salud_enfermedad_descripcion') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="salud_responsable_cuidados"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Responsible for Care</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="salud_afecta_actividades"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Affects Activities</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Identity Information -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Identity Information</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label for="identidad_grupo_etnico" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Ethnic Group
                    </label>
                    <input type="text" id="identidad_grupo_etnico" wire:model="identidad_grupo_etnico"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('identidad_grupo_etnico') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="identidad_grupo_etnico_otro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Other Ethnic Group
                    </label>
                    <input type="text" id="identidad_grupo_etnico_otro" wire:model="identidad_grupo_etnico_otro"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('identidad_grupo_etnico_otro') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="identidad_genero" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Gender
                    </label>
                    <input type="text" id="identidad_genero" wire:model="identidad_genero"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('identidad_genero') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="identidad_genero_otro" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Other Gender
                    </label>
                    <input type="text" id="identidad_genero_otro" wire:model="identidad_genero_otro"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                    @error('identidad_genero_otro') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Required Documents</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="doc_cedula"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">ID Card</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="doc_titulo"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Title Document</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="doc_comprobante_ingreso"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Income Proof</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="doc_sociales"
                            class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2" />
                        <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">Social Documents</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Improvements and Observations -->
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-zinc-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Additional Information</h2>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="mejoras" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Improvements
                    </label>
                    <textarea id="mejoras" wire:model="mejoras" rows="3"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    @error('mejoras') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="observaciones" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Observations
                    </label>
                    <textarea id="observaciones" wire:model="observaciones" rows="3"
                        class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                    @error('observaciones') <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pb-4">
            <button type="button" wire:click="cancel"
                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800 rounded-lg transition-colors">
                Cancel
            </button>
            <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors">
                Save Changes
            </button>
        </div>
    </form>
</div>
