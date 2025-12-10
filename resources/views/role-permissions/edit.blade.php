@php
    $title = 'Configurar Permisos - ' . $role->name;
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-6xl">
            <div class="mb-4">
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('role-permissions.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Configurar Permisos: {{ $role->name }}</h1>
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Selecciona las páginas y estados que este rol puede acceder</p>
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

            <form action="{{ route('role-permissions.update', $role) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Permisos de Páginas</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Selecciona las páginas a las que este rol puede acceder y configura qué estados puede ver en cada una.</p>

                    <div class="space-y-6">
                        @foreach ($availablePages as $route => $label)
                            @php
                                $permission = $permissions->get($route);
                                $isEnabled = $permission !== null;
                            @endphp

                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 {{ $isEnabled ? 'bg-blue-50 dark:bg-blue-900/10' : '' }}">
                                <div class="flex items-start">
                                    <div class="flex items-center h-5">
                                        <input
                                            type="hidden"
                                            name="permissions[{{ $loop->index }}][page_route]"
                                            value="{{ $route }}"
                                        >
                                        <input
                                            type="checkbox"
                                            name="permissions[{{ $loop->index }}][enabled]"
                                            id="page_{{ $route }}"
                                            value="1"
                                            {{ $isEnabled ? 'checked' : '' }}
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                            onchange="togglePageConfig(this, 'config_{{ $loop->index }}')"
                                        >
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <label for="page_{{ $route }}" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                            {{ $label }}
                                        </label>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Ruta: {{ $route }}</p>

                                        <div id="config_{{ $loop->index }}" class="mt-4 space-y-3 {{ $isEnabled ? '' : 'hidden' }}">
                                            @if (str_contains($route, 'applicants'))
                                                <div class="border-t border-gray-200 dark:border-gray-600 pt-3">
                                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                        Control de Estados
                                                    </label>

                                                    <div class="flex items-center mb-3">
                                                        <input
                                                            type="checkbox"
                                                            name="permissions[{{ $loop->index }}][can_view_all_estados]"
                                                            id="all_estados_{{ $loop->index }}"
                                                            value="1"
                                                            {{ $permission?->can_view_all_estados ? 'checked' : '' }}
                                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                            onchange="toggleEstadosSelect(this, 'estados_{{ $loop->index }}')"
                                                        >
                                                        <label for="all_estados_{{ $loop->index }}" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                                                            Puede ver todos los estados
                                                        </label>
                                                    </div>

                                                    <div id="estados_{{ $loop->index }}" class="{{ $permission?->can_view_all_estados ? 'hidden' : '' }}">
                                                        <label class="block text-sm text-gray-600 dark:text-gray-400 mb-2">
                                                            Selecciona estados permitidos:
                                                        </label>
                                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-3 bg-gray-50 dark:bg-zinc-800 rounded border border-gray-200 dark:border-gray-600">
                                                            @foreach ($estados as $estado)
                                                                <div class="flex items-center">
                                                                    <input
                                                                        type="checkbox"
                                                                        name="permissions[{{ $loop->parent->index }}][allowed_estados][]"
                                                                        id="estado_{{ $loop->parent->index }}_{{ $estado->id }}"
                                                                        value="{{ $estado->id }}"
                                                                        {{ in_array($estado->id, $permission?->allowed_estados ?? []) ? 'checked' : '' }}
                                                                        class="h-3 w-3 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                                                    >
                                                                    <label for="estado_{{ $loop->parent->index }}_{{ $estado->id }}" class="ml-2 block text-xs text-gray-700 dark:text-gray-300">
                                                                        {{ $estado->nombre }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <p class="text-xs text-gray-500 dark:text-gray-400 italic">Esta página no requiere configuración de estados</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a
                        href="{{ route('role-permissions.index') }}"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
                    >
                        Cancelar
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                    >
                        Guardar Permisos
                    </button>
                </div>
            </form>
        </div>
    </flux:main>

    <script>
        function togglePageConfig(checkbox, configId) {
            const configDiv = document.getElementById(configId);
            if (checkbox.checked) {
                configDiv.classList.remove('hidden');
                checkbox.closest('.rounded-lg').classList.add('bg-blue-50', 'dark:bg-blue-900/10');
            } else {
                configDiv.classList.add('hidden');
                checkbox.closest('.rounded-lg').classList.remove('bg-blue-50', 'dark:bg-blue-900/10');
            }
        }

        function toggleEstadosSelect(checkbox, selectId) {
            const selectDiv = document.getElementById(selectId);
            if (checkbox.checked) {
                selectDiv.classList.add('hidden');
            } else {
                selectDiv.classList.remove('hidden');
            }
        }
    </script>
</x-layouts.app.sidebar>
