@php
    $title = 'Visitas - ' . $applicant->postulante_nombre;
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-6xl">
            <div class="mb-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <a href="{{ route('applicants.show', $applicant) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Visitas Programadas</h1>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Beneficiario: {{ $applicant->postulante_nombre }} - CI: {{ $applicant->postulante_ci }}
                        </p>
                    </div>
                    @if($applicant->atcAssignment)
                        <a
                            href="{{ route('scheduled-visits.create', $applicant) }}"
                            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Nueva Visita
                        </a>
                    @endif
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
                @if($visits->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-zinc-800">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Fecha/Hora
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        ATC
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Propósito
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Estado
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Programado por
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($visits as $visit)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $visit->scheduled_date->format('d/m/Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $visit->scheduled_date->format('H:i') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ $visit->constructionEntity->name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 dark:text-white max-w-xs truncate">
                                                {{ $visit->purpose ?? '-' }}
                                            </div>
                                            @if($visit->notes)
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ Str::limit($visit->notes, 50) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium rounded
                                                @if($visit->status === 'completed') bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-200
                                                @elseif($visit->status === 'cancelled') bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200
                                                @else bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-200 @endif
                                            ">
                                                {{ \App\Models\ScheduledVisit::STATUSES[$visit->status] ?? $visit->status }}
                                            </span>
                                            @if($visit->status === 'completed')
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ $visit->completed_at->format('d/m/Y H:i') }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ $visit->scheduledBy->name ?? 'Desconocido' }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $visit->created_at->format('d/m/Y') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @if($visit->status === 'pending')
                                                <form action="{{ route('scheduled-visits.complete', [$applicant, $visit]) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 mr-3"
                                                        onclick="return confirm('¿Marcar esta visita como completada?')"
                                                    >
                                                        Completar
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ route('scheduled-visits.destroy', [$applicant, $visit]) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300"
                                                    onclick="return confirm('¿Estás seguro de eliminar esta visita?')"
                                                >
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No hay visitas programadas</p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Comienza programando una nueva visita</p>
                    </div>
                @endif
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
