<?php

use App\Models\Estado;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app'), Title('Edit Estado')] class extends Component {
    public Estado $estado;

    public $nombre = '';
    public $color = '#6B7280';
    public $descripcion = '';
    public $orden = 0;
    public $es_inicial = false;
    public $es_final = false;
    public $activo = true;

    public function mount(Estado $estado): void
    {
        $this->estado = $estado;
        $this->nombre = $estado->nombre;
        $this->color = $estado->color;
        $this->descripcion = $estado->descripcion;
        $this->orden = $estado->orden;
        $this->es_inicial = $estado->es_inicial;
        $this->es_final = $estado->es_final;
        $this->activo = $estado->activo;
    }

    public function updateEstado(): void
    {
        $validated = $this->validate([
            'nombre' => ['required', 'string', 'max:255', Rule::unique('estados', 'nombre')->ignore($this->estado->id)],
            'color' => ['required', 'string', 'max:7'],
            'descripcion' => ['nullable', 'string'],
            'orden' => ['required', 'integer', 'min:0'],
            'es_inicial' => ['boolean'],
            'es_final' => ['boolean'],
            'activo' => ['boolean'],
        ]);

        $this->estado->update($validated);

        session()->flash('status', 'Estado updated successfully.');

        $this->redirect(route('estados.index'), navigate: true);
    }

    public function cancel(): void
    {
        $this->redirect(route('estados.index'), navigate: true);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Edit Estado</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update application state information</p>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900">
            <div class="p-6">
                <form wire:submit="updateEstado" class="space-y-6">
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Name') }} *
                        </label>
                        <input
                            type="text"
                            id="nombre"
                            wire:model="nombre"
                            required
                            autofocus
                            class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        @error('nombre')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Color') }} *
                        </label>
                        <div class="flex items-center gap-3">
                            <input
                                type="color"
                                id="color"
                                wire:model.live="color"
                                required
                                class="h-10 w-20 border border-neutral-300 dark:border-neutral-600 rounded-lg cursor-pointer"
                            />
                            <input
                                type="text"
                                wire:model="color"
                                class="flex-1 px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="#6B7280"
                            />
                            <div class="w-10 h-10 rounded-lg border border-neutral-300 dark:border-neutral-600" style="background-color: {{ $color }}"></div>
                        </div>
                        @error('color')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Description') }}
                        </label>
                        <textarea
                            id="descripcion"
                            wire:model="descripcion"
                            rows="3"
                            class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        ></textarea>
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="orden" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Order') }} *
                        </label>
                        <input
                            type="number"
                            id="orden"
                            wire:model="orden"
                            required
                            min="0"
                            class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        @error('orden')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Defines the workflow sequence</p>
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                wire:model="es_inicial"
                                class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2"
                            />
                            <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Initial State') }}</span>
                        </label>
                        <p class="ml-6 text-xs text-gray-500 dark:text-gray-400">New applicants will be assigned to this state</p>

                        <label class="flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                wire:model="es_final"
                                class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2"
                            />
                            <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Final State') }}</span>
                        </label>
                        <p class="ml-6 text-xs text-gray-500 dark:text-gray-400">No transitions allowed from this state</p>

                        <label class="flex items-center cursor-pointer">
                            <input
                                type="checkbox"
                                wire:model="activo"
                                class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2"
                            />
                            <span class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Active') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-200 dark:border-neutral-700">
                        <button
                            type="button"
                            wire:click="cancel"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800 rounded-lg transition-colors"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
