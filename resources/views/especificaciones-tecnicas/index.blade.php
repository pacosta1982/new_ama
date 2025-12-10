@php
    $title = 'Especificaciones Técnicas - ' . $applicant->postulante_nombre;
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-7xl">
            <div class="mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <a href="{{ route('applicants.show', $applicant) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Especificaciones Técnicas</h1>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Beneficiario: {{ $applicant->postulante_nombre }} - CI: {{ $applicant->postulante_ci }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        @if($especificaciones->count() > 0)
                            <a
                                href="{{ route('especificaciones-tecnicas.print', $applicant) }}"
                                target="_blank"
                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Imprimir
                            </a>
                        @endif
                        <a
                            href="{{ route('especificaciones-tecnicas.create', $applicant) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Agregar Rubro
                        </a>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900">
                @if($especificaciones->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-zinc-800">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Rubro
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Cantidad
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Precio Rubro
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Precio Actual
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Diferencia
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Costo Total
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-gray-700">
                                @php
                                    $totalGeneral = 0;
                                @endphp
                                @foreach ($especificaciones as $esp)
                                    @php
                                        $totalGeneral += $esp->costo_total;
                                    @endphp
                                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $esp->rubro->name }}
                                            </div>
                                            @if($esp->observaciones)
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ Str::limit($esp->observaciones, 50) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ number_format($esp->cantidad, 2) }} {{ $esp->rubro->measurementUnit->symbol }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ $esp->rubro->precio_unitario ? '₲ ' . number_format($esp->rubro->precio_unitario, 2) : '-' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                ₲ {{ number_format($esp->precio_actual, 2) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($esp->diferencia_precio !== null)
                                                <div class="text-sm {{ $esp->diferencia_precio > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}">
                                                    {{ $esp->diferencia_precio > 0 ? '+' : '' }}₲ {{ number_format($esp->diferencia_precio, 2) }}
                                                </div>
                                                @if($esp->porcentaje_diferencia !== null)
                                                    <div class="text-xs {{ $esp->diferencia_precio > 0 ? 'text-red-500 dark:text-red-400' : 'text-green-500 dark:text-green-400' }}">
                                                        ({{ $esp->diferencia_precio > 0 ? '+' : '' }}{{ number_format($esp->porcentaje_diferencia, 1) }}%)
                                                    </div>
                                                @endif
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                                ₲ {{ number_format($esp->costo_total, 2) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a
                                                href="{{ route('especificaciones-tecnicas.edit', [$applicant, $esp]) }}"
                                                class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 mr-3"
                                            >
                                                Editar
                                            </a>
                                            <form action="{{ route('especificaciones-tecnicas.destroy', [$applicant, $esp]) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300"
                                                    onclick="return confirm('¿Estás seguro de eliminar esta especificación técnica?')"
                                                >
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="bg-gray-100 dark:bg-zinc-800 font-semibold">
                                    <td colspan="5" class="px-6 py-4 text-right text-sm text-gray-900 dark:text-white">
                                        TOTAL GENERAL:
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                        ₲ {{ number_format($totalGeneral, 2) }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No hay especificaciones técnicas</p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Comienza agregando rubros a la obra</p>
                    </div>
                @endif
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
