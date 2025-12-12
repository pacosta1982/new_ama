<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Diagnóstico Técnico</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Beneficiario: {{ $applicant->postulante_nombre }} (CI: {{ $applicant->postulante_ci }})
            </p>
            @if($applicant->diagnostico_tecnico_fecha)
                <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">
                    Fecha de creación: {{ $applicant->diagnostico_tecnico_fecha->format('d/m/Y H:i') }}
                </p>
            @endif
        </div>
        <div class="flex gap-2">
            <flux:button variant="ghost" href="{{ route('applicants.show', $applicant) }}" wire:navigate>
                Volver a Detalles
            </flux:button>
            @if(auth()->user()->hasRole('ATC'))
                <flux:button href="{{ route('diagnostico-tecnico.edit', $applicant) }}" wire:navigate>
                    Editar Diagnóstico
                </flux:button>
            @endif
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-8 dark:border-gray-700 dark:bg-zinc-900">
        <div class="prose dark:prose-invert prose-headings:text-gray-900 dark:prose-headings:text-white prose-p:text-gray-700 dark:prose-p:text-gray-300 prose-a:text-blue-600 dark:prose-a:text-blue-400 prose-strong:text-gray-900 dark:prose-strong:text-white max-w-none">
            {!! $applicant->diagnostico_tecnico !!}
        </div>
    </div>
</div>
