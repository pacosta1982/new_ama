<?php

use App\Models\FormularioInscripcion;
use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};
use Livewire\WithPagination;

new #[Layout('components.layouts.app'), Title('Applicants')] class extends Component {
    use WithPagination;

    public $search = '';
    public $sortBy = 'fecha_envio';
    public $sortDirection = 'desc';

    /**
     * Reset pagination when search changes.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Toggle sort order by score.
     */
    public function sortByScore(): void
    {
        if ($this->sortBy === 'score') {
            $this->sortDirection = $this->sortDirection === 'desc' ? 'asc' : 'desc';
        } else {
            $this->sortBy = 'score';
            $this->sortDirection = 'desc';
        }
        $this->resetPage();
    }

    /**
     * Sort by date.
     */
    public function sortByDate(): void
    {
        $this->sortBy = 'fecha_envio';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    /**
     * Get the applicants for display.
     */
    public function with(): array
    {
        $query = FormularioInscripcion::query();

        // Apply role-based estado filtering
        $user = auth()->user();
        $isAdmin = $user->roles()->where('name', 'Admin')->exists();

        if (!$isAdmin) {
            // Get allowed estados from all user's roles
            $allowedEstados = [];
            $canViewAll = false;

            foreach ($user->roles as $role) {
                if ($role->canViewAllEstados()) {
                    $canViewAll = true;
                    break;
                }
                $allowedEstados = array_merge($allowedEstados, $role->getAllowedEstados());
            }

            // If user doesn't have permission to view all estados, filter by allowed ones
            if (!$canViewAll) {
                $allowedEstados = array_unique($allowedEstados);
                if (!empty($allowedEstados)) {
                    $query->whereIn('estado_id', $allowedEstados);
                } else {
                    // No estados allowed, return empty result
                    $query->whereRaw('1 = 0');
                }
            }
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('postulante_nombre', 'like', '%' . $this->search . '%')
                  ->orWhere('postulante_ci', 'like', '%' . $this->search . '%')
                  ->orWhere('postulante_email', 'like', '%' . $this->search . '%')
                  ->orWhere('inmueble_municipio', 'like', '%' . $this->search . '%');
            });
        }

        // Apply sorting
        if ($this->sortBy === 'score') {
            $query->leftJoin('applicant_scores', 'formulario_inscripcion.id', '=', 'applicant_scores.formulario_id')
                  ->select('formulario_inscripcion.*', 'applicant_scores.puntaje_total')
                  ->orderBy('applicant_scores.puntaje_total', $this->sortDirection);
        } else {
            $query->orderBy('fecha_envio', $this->sortDirection);
        }

        return [
            'applicants' => $query->paginate(10),
        ];
    }

    /**
     * Delete an applicant.
     */
    public function deleteApplicant(int $applicantId): void
    {
        $applicant = FormularioInscripcion::findOrFail($applicantId);
        $applicant->delete();

        session()->flash('status', 'Applicant deleted successfully.');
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
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('Applicants') }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Manage housing subsidy applicants') }}</p>
        </div>
        <div class="flex gap-2">
            <div class="flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
                <button
                    wire:click="sortByDate"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium transition-colors {{ $sortBy === 'fecha_envio' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-zinc-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-700' }}"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    {{ __('Date') }}
                </button>
                <button
                    wire:click="sortByScore"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium border-l border-gray-300 dark:border-gray-600 transition-colors {{ $sortBy === 'score' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-zinc-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-700' }}"
                >
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                    </svg>
                    {{ __('Score') }}
                    @if($sortBy === 'score')
                        @if($sortDirection === 'desc')
                            <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"></path>
                            </svg>
                        @else
                            <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"></path>
                            </svg>
                        @endif
                    @endif
                </button>
            </div>
            <a
                href="{{ route('applicants.print', ['sortBy' => $sortBy, 'sortDirection' => $sortDirection, 'search' => $search]) }}"
                target="_blank"
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-zinc-800 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-zinc-700 rounded-lg transition-colors"
            >
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                {{ __('Print') }}
            </a>
            <a
                href="{{ route('applicants.create') }}"
                wire:navigate
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
            >
                {{ __('New Applicant') }}
            </a>
        </div>
    </div>

    <div class="mb-4">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="{{ __('Search by name, CI, email or municipality...') }}"
            class="w-full px-4 py-2 border border-neutral-200 dark:border-neutral-700 rounded-lg bg-white dark:bg-zinc-900 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400"
        />
    </div>

    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900">
        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-neutral-200 dark:divide-neutral-700">
                <thead class="bg-neutral-50 dark:bg-zinc-800">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Applicant') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('CI') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Contact') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Municipality') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Estado') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Score') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Submitted') }}
                        </th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            {{ __('Actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse ($applicants as $applicant)
                        <tr class="hover:bg-neutral-50 dark:hover:bg-zinc-800 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white font-semibold">
                                        {{ strtoupper(substr($applicant->postulante_nombre ?? 'N/A', 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white">
                                            {{ $applicant->postulante_nombre ?? 'N/A' }}
                                        </div>
                                        @if($applicant->postulante_edad)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $applicant->postulante_edad }} {{ __('years') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $applicant->postulante_ci ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="text-gray-700 dark:text-gray-300">
                                    {{ $applicant->postulante_telefono ?? '-' }}
                                </div>
                                @if($applicant->postulante_email)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $applicant->postulante_email }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $applicant->inmueble_municipio ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($applicant->estado)
                                    <span class="inline-flex items-center gap-2 rounded-md px-2 py-1 text-xs font-medium" style="background-color: {{ $applicant->estado->color }}20; color: {{ $applicant->estado->color }}">
                                        <div class="w-2 h-2 rounded-full" style="background-color: {{ $applicant->estado->color }}"></div>
                                        {{ $applicant->estado->nombre }}
                                    </span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($applicant->score)
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                                            {{ number_format($applicant->score->puntaje_total, 2) }}
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">pts</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 dark:text-gray-500 text-xs">No calculado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">
                                {{ $applicant->fecha_envio->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a
                                        href="{{ route('applicants.show', $applicant) }}"
                                        wire:navigate
                                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors"
                                    >
                                        {{ __('View') }}
                                    </a>
                                    <a
                                        href="{{ route('applicants.edit', $applicant) }}"
                                        wire:navigate
                                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-900/20 rounded-lg transition-colors"
                                    >
                                        {{ __('Edit') }}
                                    </a>
                                    <button
                                        wire:click="deleteApplicant({{ $applicant->id }})"
                                        wire:confirm="Are you sure you want to delete this applicant?"
                                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                                    >
                                        {{ __('Delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                {{ __('No applicants found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($applicants->hasPages())
        <div class="mt-4">
            {{ $applicants->links() }}
        </div>
    @endif
</div>
