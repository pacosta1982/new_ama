@php
    $title = 'Asignar ATC - ' . $applicant->postulante_nombre;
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
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Asignar Entidad Constructora (ATC)</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Asigna o cambia la entidad constructora para el beneficiario</p>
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
                            <strong>Estado:</strong> {{ $applicant->estado->nombre ?? 'Sin estado' }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($currentAssignment)
                <div class="rounded-xl border border-yellow-200 dark:border-yellow-800 bg-yellow-50 dark:bg-yellow-900/20 p-4 mb-4">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div class="flex-1">
                            <h3 class="text-sm font-semibold text-yellow-900 dark:text-yellow-200 mb-1">ATC Actual</h3>
                            <p class="text-sm text-yellow-800 dark:text-yellow-300">
                                <strong>Entidad:</strong> {{ $currentAssignment->constructionEntity->name }}<br>
                                @if ($currentAssignment->descripcion)
                                    <strong>Descripción:</strong> {{ $currentAssignment->descripcion }}<br>
                                @endif
                                <strong>Asignado por:</strong> {{ $currentAssignment->assignedBy->name ?? 'Desconocido' }}<br>
                                <strong>Fecha:</strong> {{ $currentAssignment->created_at->format('d/m/Y H:i') }}
                            </p>
                            <p class="text-xs text-yellow-700 dark:text-yellow-400 mt-2 italic">
                                Al guardar, se reemplazará la asignación actual por la nueva.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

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
                <form action="{{ route('atc-assignments.update', $applicant) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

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
                            <option value="">Seleccione una entidad constructora</option>
                            @foreach ($entities as $entity)
                                <option
                                    value="{{ $entity->id }}"
                                    {{ old('construction_entity_id', $currentAssignment?->construction_entity_id) == $entity->id ? 'selected' : '' }}
                                >
                                    {{ $entity->name }}
                                    @if ($entity->razon_social)
                                        - {{ $entity->razon_social }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Selecciona la entidad constructora que se encargará de este beneficiario
                        </p>
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Descripción / Observaciones
                        </label>
                        <textarea
                            name="descripcion"
                            id="descripcion"
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            placeholder="Agregue cualquier observación o detalle relevante sobre esta asignación..."
                        >{{ old('descripcion', $currentAssignment?->descripcion) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Este campo es opcional pero puede ser útil para documentar motivos de asignación o cambios
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a
                            href="{{ route('applicants.show', $applicant) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        >
                            Cancelar
                        </a>
                        <div class="flex items-center gap-3">
                            @if ($currentAssignment)
                                <button
                                    type="button"
                                    onclick="event.preventDefault(); if(confirm('¿Estás seguro de eliminar la asignación actual?')) { document.getElementById('delete-form').submit(); }"
                                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg transition-colors"
                                >
                                    Eliminar Asignación
                                </button>
                            @endif
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                            >
                                {{ $currentAssignment ? 'Actualizar Asignación' : 'Asignar ATC' }}
                            </button>
                        </div>
                    </div>
                </form>

                @if ($currentAssignment)
                    <form id="delete-form" action="{{ route('atc-assignments.destroy', $applicant) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
