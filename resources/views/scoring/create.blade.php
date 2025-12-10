@php
    $title = 'Nuevo Criterio de Scoring';
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-4xl">
            <div class="mb-4">
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('scoring.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Nuevo Criterio de Scoring</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Define un nuevo criterio para evaluar postulantes</p>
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
                <form action="{{ route('scoring.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nombre del Criterio *
                            </label>
                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                value="{{ old('nombre') }}"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                                placeholder="Ej: Nivel de Ingresos Familiares"
                            >
                        </div>

                        <div class="md:col-span-2">
                            <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Descripci�n
                            </label>
                            <textarea
                                name="descripcion"
                                id="descripcion"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                                placeholder="Describe el prop�sito y funcionamiento del criterio"
                            >{{ old('descripcion') }}</textarea>
                        </div>

                        <div>
                            <label for="tipo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tipo de Criterio *
                            </label>
                            <select
                                name="tipo"
                                id="tipo"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="">Seleccione un tipo</option>
                                @foreach($tipos as $key => $label)
                                    <option value="{{ $key }}" {{ old('tipo') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="peso" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Peso (Multiplicador) *
                            </label>
                            <input
                                type="number"
                                name="peso"
                                id="peso"
                                value="{{ old('peso', 1) }}"
                                min="1"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            >
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                El peso multiplica el puntaje base del criterio
                            </p>
                        </div>

                        <div>
                            <label for="orden" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Orden *
                            </label>
                            <input
                                type="number"
                                name="orden"
                                id="orden"
                                value="{{ old('orden', 0) }}"
                                min="0"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            >
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Define el orden de evaluaci�n del criterio
                            </p>
                        </div>

                        <div class="flex items-center">
                            <input
                                type="checkbox"
                                name="activo"
                                id="activo"
                                {{ old('activo', true) ? 'checked' : '' }}
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                            >
                            <label for="activo" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                Criterio Activo
                            </label>
                        </div>

                        <div class="md:col-span-2">
                            <label for="configuracion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Configuraci�n (JSON) *
                            </label>
                            <textarea
                                name="configuracion"
                                id="configuracion"
                                rows="10"
                                required
                                class="w-full px-3 py-2 font-mono text-sm border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                                placeholder='{"rangos": [{"min": 0, "max": 5000, "puntos": 10}]}'
                            >{{ old('configuracion', '{}') }}</textarea>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Ingrese la configuraci�n en formato JSON v�lido seg�n el tipo de criterio seleccionado.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a
                            href="{{ route('scoring.index') }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        >
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            Crear Criterio
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-4 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-800">
                <h3 class="text-sm font-semibold text-yellow-900 dark:text-yellow-200 mb-2">Ejemplos de Configuraci�n JSON por Tipo</h3>
                <div class="text-xs text-yellow-800 dark:text-yellow-300 space-y-2 font-mono">
                    <div>
                        <strong>rango_ingreso / grupo_familiar / edad:</strong>
                        <pre class="mt-1 p-2 bg-yellow-100 dark:bg-yellow-900/40 rounded">{"rangos": [{"min": 0, "max": 5000, "puntos": 10}, {"min": 5000, "max": 10000, "puntos": 5}]}</pre>
                    </div>
                    <div>
                        <strong>vulnerabilidad:</strong>
                        <pre class="mt-1 p-2 bg-yellow-100 dark:bg-yellow-900/40 rounded">{"discapacidad_puntos": 15, "embarazo_puntos": 10, "enfermedad_puntos": 10, "jefe_hogar_puntos": 10}</pre>
                    </div>
                    <div>
                        <strong>salud:</strong>
                        <pre class="mt-1 p-2 bg-yellow-100 dark:bg-yellow-900/40 rounded">{"discapacidad_puntos": 10, "embarazo_puntos": 8, "enfermedad_puntos": 8, "responsable_cuidados_puntos": 5}</pre>
                    </div>
                    <div>
                        <strong>documentos:</strong>
                        <pre class="mt-1 p-2 bg-yellow-100 dark:bg-yellow-900/40 rounded">{"puntos_max": 10}</pre>
                    </div>
                    <div>
                        <strong>estado_civil:</strong>
                        <pre class="mt-1 p-2 bg-yellow-100 dark:bg-yellow-900/40 rounded">{"valores": [{"estado": "casado", "puntos": 10}, {"estado": "soltero", "puntos": 5}], "puntos_default": 0}</pre>
                    </div>
                </div>
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
