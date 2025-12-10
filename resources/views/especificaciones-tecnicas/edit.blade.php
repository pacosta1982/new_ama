@php
    $title = 'Editar Especificación Técnica';
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-4xl">
            <div class="mb-4">
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('especificaciones-tecnicas.index', $applicant) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Editar Especificación Técnica</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Modifica el rubro, cantidad o precio actual</p>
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
                            <strong>CI:</strong> {{ $applicant->postulante_ci }}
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
                <form action="{{ route('especificaciones-tecnicas.update', [$applicant, $especificacion]) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="rubro_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Rubro *
                        </label>
                        <select
                            name="rubro_id"
                            id="rubro_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            onchange="updatePrecioRubro()"
                        >
                            <option value="">Seleccionar rubro</option>
                            @foreach ($rubros as $rubro)
                                <option
                                    value="{{ $rubro->id }}"
                                    data-precio="{{ $rubro->precio_unitario }}"
                                    data-unidad="{{ $rubro->measurementUnit->symbol }}"
                                    {{ old('rubro_id', $especificacion->rubro_id) == $rubro->id ? 'selected' : '' }}
                                >
                                    {{ $rubro->name }} ({{ $rubro->measurementUnit->name }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400" id="precioRubroInfo">
                            Selecciona un rubro para ver su precio de referencia
                        </p>
                    </div>

                    <div>
                        <label for="cantidad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Cantidad *
                        </label>
                        <input
                            type="number"
                            name="cantidad"
                            id="cantidad"
                            value="{{ old('cantidad', $especificacion->cantidad) }}"
                            required
                            step="0.01"
                            min="0.01"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            placeholder="0.00"
                            oninput="calculateTotal()"
                        >
                    </div>

                    <div>
                        <label for="precio_actual" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Precio Actual (por unidad) *
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-gray-500 dark:text-gray-400">₲</span>
                            <input
                                type="number"
                                name="precio_actual"
                                id="precio_actual"
                                value="{{ old('precio_actual', $especificacion->precio_actual) }}"
                                required
                                step="0.01"
                                min="0"
                                class="w-full pl-8 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                                placeholder="0.00"
                                oninput="calculateTotal()"
                            >
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Precio actual en el mercado por unidad de medida
                        </p>
                    </div>

                    <div id="totalInfo" class="hidden p-4 bg-gray-50 dark:bg-zinc-800 rounded-lg border border-gray-200 dark:border-gray-700">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Resumen:</div>
                        <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex justify-between">
                                <span>Costo Total:</span>
                                <span class="font-semibold text-gray-900 dark:text-white" id="costoTotal">₲ 0.00</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="observaciones" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Observaciones
                        </label>
                        <textarea
                            name="observaciones"
                            id="observaciones"
                            rows="4"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-800 dark:text-white"
                            placeholder="Notas o comentarios adicionales..."
                        >{{ old('observaciones', $especificacion->observaciones) }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a
                            href="{{ route('especificaciones-tecnicas.index', $applicant) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                        >
                            Cancelar
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            Actualizar Especificación
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </flux:main>

    <script>
        function updatePrecioRubro() {
            const select = document.getElementById('rubro_id');
            const option = select.options[select.selectedIndex];
            const precio = option.getAttribute('data-precio');
            const unidad = option.getAttribute('data-unidad');
            const info = document.getElementById('precioRubroInfo');

            if (precio && precio !== 'null') {
                info.textContent = `Precio de referencia del rubro: ₲ ${parseFloat(precio).toLocaleString('es-PY', {minimumFractionDigits: 2, maximumFractionDigits: 2})} por ${unidad}`;
                info.classList.remove('text-gray-500', 'dark:text-gray-400');
                info.classList.add('text-blue-600', 'dark:text-blue-400', 'font-medium');
            } else if (select.value) {
                info.textContent = 'Este rubro no tiene precio de referencia registrado';
                info.classList.remove('text-blue-600', 'dark:text-blue-400', 'font-medium');
                info.classList.add('text-gray-500', 'dark:text-gray-400');
            } else {
                info.textContent = 'Selecciona un rubro para ver su precio de referencia';
                info.classList.remove('text-blue-600', 'dark:text-blue-400', 'font-medium');
                info.classList.add('text-gray-500', 'dark:text-gray-400');
            }

            calculateTotal();
        }

        function calculateTotal() {
            const cantidad = parseFloat(document.getElementById('cantidad').value) || 0;
            const precioActual = parseFloat(document.getElementById('precio_actual').value) || 0;
            const totalInfo = document.getElementById('totalInfo');
            const costoTotal = document.getElementById('costoTotal');

            if (cantidad > 0 && precioActual > 0) {
                const total = cantidad * precioActual;
                costoTotal.textContent = `₲ ${total.toLocaleString('es-PY', {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
                totalInfo.classList.remove('hidden');
            } else {
                totalInfo.classList.add('hidden');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updatePrecioRubro();
            calculateTotal();
        });
    </script>
</x-layouts.app.sidebar>
