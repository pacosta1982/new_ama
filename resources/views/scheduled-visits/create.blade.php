@php
    $title = 'Calendarizar Visita - ' . $applicant->postulante_nombre;
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-4xl">
            <div class="mb-4">
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('applicants.show', $applicant) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Calendarizar Visita</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Programa una visita de la ATC al beneficiario</p>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-blue-50 dark:bg-blue-900/20 p-4 mb-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-200 mb-1">Beneficiario</h3>
                        <p class="text-sm text-blue-800 dark:text-blue-300">
                            <strong>Nombre:</strong> {{ $applicant->postulante_nombre }}<br>
                            <strong>CI:</strong> {{ $applicant->postulante_ci }}<br>
                            <strong>Dirección:</strong> {{ $applicant->inmueble_direccion ?? 'No especificada' }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 dark:bg-red-900/20 p-4 border border-red-200 dark:border-red-800">
                    <div class="flex">
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                Hay {{ count($errors) }} error(es) en el formulario:
                            </h3>
                            <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                <form action="{{ route('scheduled-visits.store', $applicant) }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="construction_entity_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Entidad Constructora (ATC) *
                        </label>
                        <select
                            name="construction_entity_id"
                            id="construction_entity_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                        >
                            @foreach ($entities as $entity)
                                <option value="{{ $entity->id }}" {{ old('construction_entity_id', $applicant->atcAssignment?->construction_entity_id) == $entity->id ? 'selected' : '' }}>
                                    {{ $entity->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="scheduled_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Fecha y Hora de la Visita *
                        </label>
                        <input
                            type="datetime-local"
                            name="scheduled_date"
                            id="scheduled_date"
                            value="{{ old('scheduled_date') }}"
                            required
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                        >
                    </div>

                    <div>
                        <label for="purpose" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Propósito de la Visita
                        </label>
                        <input
                            type="text"
                            name="purpose"
                            id="purpose"
                            value="{{ old('purpose') }}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            placeholder="Ej: Inspección inicial, Medición de terreno, Entrega de documentos"
                        >
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Notas Adicionales
                        </label>
                        <textarea
                            name="notes"
                            id="notes"
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            placeholder="Información adicional sobre la visita..."
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a
                            href="{{ route('applicants.show', $applicant) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        >
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            Calendarizar Visita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
