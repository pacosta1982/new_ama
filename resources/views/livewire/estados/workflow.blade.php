<?php

use App\Models\Estado;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new #[Layout('components.layouts.app'), Title('Workflow Management')] class extends Component {
    public $estadoOrigenId = null;
    public $transicionesSeleccionadas = [];

    public function with(): array
    {
        $estados = Estado::orderBy('orden')->get();

        return [
            'estados' => $estados,
            'estadoOrigen' => $this->estadoOrigenId ? Estado::find($this->estadoOrigenId) : null,
        ];
    }

    public function selectEstado($estadoId): void
    {
        $this->estadoOrigenId = $estadoId;
        $estado = Estado::find($estadoId);

        // Load existing transitions
        $this->transicionesSeleccionadas = $estado->transicionesPermitidas()->pluck('estados.id')->toArray();
    }

    public function saveTransitions(): void
    {
        if (!$this->estadoOrigenId) {
            return;
        }

        $estado = Estado::find($this->estadoOrigenId);

        // Sync transitions
        $estado->transicionesPermitidas()->sync($this->transicionesSeleccionadas);

        session()->flash('status', 'Workflow transitions updated successfully.');
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4">
    @if (session('status'))
        <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('status') }}</p>
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('Workflow Management') }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Configure state transitions and workflow rules') }}</p>
        </div>
        <div>
            <a
                href="{{ route('estados.index') }}"
                wire:navigate
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
            >
                {{ __('Back to Estados') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Panel: Estado Selection -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Select Source State') }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Choose a state to configure its allowed transitions</p>

            <div class="space-y-2">
                @forelse ($estados as $estado)
                    <div
                        wire:click="selectEstado({{ $estado->id }})"
                        class="p-4 border-2 rounded-lg cursor-pointer transition-all {{ $estadoOrigenId === $estado->id ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-neutral-200 dark:border-neutral-700 hover:border-neutral-300 dark:hover:border-neutral-600' }}"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-4 h-4 rounded-full" style="background-color: {{ $estado->color }}"></div>
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $estado->nombre }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Order: {{ $estado->orden }}</div>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                @if($estado->es_inicial)
                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">Initial</span>
                                @endif
                                @if($estado->es_final)
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Final</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 dark:text-gray-400 py-8">No estados available. Create estados first.</p>
                @endforelse
            </div>
        </div>

        <!-- Right Panel: Transition Configuration -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Allowed Transitions') }}</h2>

            @if($estadoOrigen)
                <div class="mb-4 p-4 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        <strong>From:</strong>
                        <span class="inline-flex items-center gap-2 ml-2">
                            <div class="w-3 h-3 rounded-full" style="background-color: {{ $estadoOrigen->color }}"></div>
                            {{ $estadoOrigen->nombre }}
                        </span>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Select the states that can be reached from this state</p>
                </div>

                <form wire:submit="saveTransitions" class="space-y-4">
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($estados as $estado)
                            @if($estado->id !== $estadoOrigenId)
                                <label class="flex items-center p-3 border border-neutral-300 dark:border-neutral-600 rounded-lg hover:bg-neutral-50 dark:hover:bg-zinc-800 cursor-pointer transition-colors">
                                    <input
                                        type="checkbox"
                                        wire:model="transicionesSeleccionadas"
                                        value="{{ $estado->id }}"
                                        class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2"
                                    />
                                    <div class="ml-3 flex items-center gap-2 flex-1">
                                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $estado->color }}"></div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $estado->nombre }}</span>
                                        @if($estado->es_final)
                                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">Final</span>
                                        @endif
                                    </div>
                                </label>
                            @endif
                        @endforeach
                    </div>

                    @if($estadoOrigen->es_final)
                        <div class="p-3 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                <strong>Note:</strong> This is a final state. Transitions from final states are typically not allowed.
                            </p>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200 dark:border-neutral-700">
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            {{ __('Save Transitions') }}
                        </button>
                    </div>
                </form>
            @else
                <div class="flex flex-col items-center justify-center py-12 text-center">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <p class="text-gray-500 dark:text-gray-400">Select a state from the left panel to configure its transitions</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Visual Workflow Diagram -->
    @if(count($estados) > 0)
    <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Workflow Diagram') }}</h2>
        <div class="flex flex-wrap gap-4 items-center justify-center p-8">
            @foreach($estados->sortBy('orden') as $index => $estado)
                <div class="flex items-center gap-2">
                    <div class="text-center">
                        <div
                            class="px-4 py-3 rounded-lg border-2 {{ $estadoOrigenId === $estado->id ? 'border-blue-500 ring-2 ring-blue-200 dark:ring-blue-800' : 'border-neutral-300 dark:border-neutral-600' }}"
                            style="background-color: {{ $estado->color }}20"
                        >
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $estado->color }}"></div>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $estado->nombre }}</span>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ $estado->formularios()->count() }} applicants
                            </div>
                        </div>
                    </div>
                    @if(!$loop->last)
                        <svg class="w-6 h-6 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
