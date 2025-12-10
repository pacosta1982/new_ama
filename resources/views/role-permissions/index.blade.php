@php
    $title = 'Permisos de Roles';
@endphp

<x-layouts.app.sidebar :title="$title">
    <flux:main>
        <div class="flex h-full w-full flex-1 flex-col gap-4 max-w-6xl">
            <div class="mb-4">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Permisos de Roles</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Configura qué páginas puede acceder cada rol y qué estados puede ver</p>
            </div>

            @if (session('success'))
                <div class="rounded-lg bg-green-50 dark:bg-green-900/20 p-4 border border-green-200 dark:border-green-800">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-zinc-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Rol
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Descripción
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Páginas Permitidas
                                </th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($roles as $role)
                                <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $role->name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $role->description ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($role->name === 'Admin')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200">
                                                Acceso Total
                                            </span>
                                        @else
                                            <div class="text-sm text-gray-900 dark:text-white">
                                                {{ $role->permissions->count() }} páginas configuradas
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if ($role->name !== 'Admin')
                                            <a
                                                href="{{ route('role-permissions.edit', $role) }}"
                                                class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 bg-blue-50 dark:bg-blue-900/20 hover:bg-blue-100 dark:hover:bg-blue-900/30 rounded-lg transition-colors"
                                            >
                                                Configurar Permisos
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-500">Admin tiene acceso completo</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="text-gray-500 dark:text-gray-400">
                                            <p class="text-sm">No hay roles configurados</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-200 mb-2">Información sobre Permisos</h3>
                <ul class="text-xs text-blue-800 dark:text-blue-300 space-y-1 list-disc list-inside">
                    <li>El rol <strong>Admin</strong> tiene acceso completo a todas las páginas y estados automáticamente</li>
                    <li>Para otros roles, debes configurar explícitamente qué páginas pueden acceder</li>
                    <li>Puedes restringir qué estados de postulantes puede ver cada rol</li>
                    <li>Si un rol no tiene permisos configurados, no podrá acceder a ninguna página protegida</li>
                </ul>
            </div>
        </div>
    </flux:main>
</x-layouts.app.sidebar>
