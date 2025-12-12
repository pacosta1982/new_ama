<?php

use App\Models\FormularioInscripcion;
use App\Models\Estado;
use App\Models\ConstructionEntity;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\DB;

new #[Layout('components.layouts.app'), Title('Dashboard')] class extends Component {
    public function with(): array
    {
        $totalApplicants = FormularioInscripcion::count();
        $recentApplicants = FormularioInscripcion::where('created_at', '>=', now()->subDays(30))->count();

        // Estados statistics
        $estadosStats = Estado::withCount('formularios')
            ->orderBy('orden')
            ->get()
            ->map(function ($estado) {
                return [
                    'nombre' => $estado->nombre,
                    'color' => $estado->color,
                    'count' => $estado->formularios_count,
                ];
            });

        // Gender distribution
        $genderStats = FormularioInscripcion::select('identidad_genero', DB::raw('count(*) as count'))
            ->whereNotNull('identidad_genero')
            ->groupBy('identidad_genero')
            ->get()
            ->map(function ($item) {
                return [
                    'genero' => $item->identidad_genero ?: 'No especificado',
                    'count' => $item->count,
                ];
            });

        // Age distribution
        $ageRanges = [
            '18-25' => FormularioInscripcion::whereBetween('postulante_edad', [18, 25])->count(),
            '26-35' => FormularioInscripcion::whereBetween('postulante_edad', [26, 35])->count(),
            '36-45' => FormularioInscripcion::whereBetween('postulante_edad', [36, 45])->count(),
            '46-60' => FormularioInscripcion::whereBetween('postulante_edad', [46, 60])->count(),
            '60+' => FormularioInscripcion::where('postulante_edad', '>', 60)->count(),
        ];

        // Municipality distribution (top 5)
        $municipiosStats = FormularioInscripcion::select('inmueble_municipio', DB::raw('count(*) as count'))
            ->whereNotNull('inmueble_municipio')
            ->groupBy('inmueble_municipio')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Health statistics
        $healthStats = [
            'discapacidad' => FormularioInscripcion::where('salud_discapacidad', true)->count(),
            'embarazo' => FormularioInscripcion::where('salud_embarazo', true)->count(),
            'enfermedad' => FormularioInscripcion::where('salud_enfermedad', true)->count(),
        ];

        // Documents completion
        $documentsComplete = FormularioInscripcion::where('doc_cedula', true)
            ->where('doc_titulo', true)
            ->where('doc_comprobante_ingreso', true)
            ->where('doc_sociales', true)
            ->count();

        // Recent applications (last 7 days by day)
        $recentByDay = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = FormularioInscripcion::whereDate('created_at', $date->toDateString())->count();
            $recentByDay->push([
                'date' => $date->format('M d'),
                'count' => $count,
            ]);
        }

        // Average income
        $avgIncome = FormularioInscripcion::whereNotNull('postulante_ingreso')
            ->where('postulante_ingreso', '>', 0)
            ->avg('postulante_ingreso');

        // Construction Entities (ATC) with applicant count
        $atcStats = ConstructionEntity::withCount('atcAssignments')
            ->orderByDesc('atc_assignments_count')
            ->get()
            ->map(function ($entity) {
                return [
                    'id' => $entity->id,
                    'name' => $entity->name,
                    'count' => $entity->atc_assignments_count,
                ];
            });

        return [
            'totalApplicants' => $totalApplicants,
            'recentApplicants' => $recentApplicants,
            'estadosStats' => $estadosStats,
            'genderStats' => $genderStats,
            'ageRanges' => $ageRanges,
            'municipiosStats' => $municipiosStats,
            'healthStats' => $healthStats,
            'documentsComplete' => $documentsComplete,
            'recentByDay' => $recentByDay,
            'avgIncome' => $avgIncome,
            'atcStats' => $atcStats,
        ];
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-6">
    <!-- Stats Cards -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Applicants -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Applicants</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalApplicants) }}</p>
                </div>
                <div class="rounded-full bg-blue-100 dark:bg-blue-900/20 p-3">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Recent Applicants (Last 30 days) -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Last 30 Days</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($recentApplicants) }}</p>
                </div>
                <div class="rounded-full bg-green-100 dark:bg-green-900/20 p-3">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Documents Complete -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Documents Complete</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($documentsComplete) }}</p>
                    @if($totalApplicants > 0)
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ round(($documentsComplete / $totalApplicants) * 100) }}% of total</p>
                    @endif
                </div>
                <div class="rounded-full bg-purple-100 dark:bg-purple-900/20 p-3">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Average Income -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Average Income</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">₲{{ $avgIncome ? number_format($avgIncome, 0) : '0' }}</p>
                </div>
                <div class="rounded-full bg-yellow-100 dark:bg-yellow-900/20 p-3">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid gap-4 md:grid-cols-2">
        <!-- Estados Distribution -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Applicants by Estado</h3>
            <div class="space-y-3">
                @forelse($estadosStats as $estado)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $estado['color'] }}"></div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $estado['nombre'] }}</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $estado['count'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all" style="width: {{ $totalApplicants > 0 ? ($estado['count'] / $totalApplicants) * 100 : 0 }}%; background-color: {{ $estado['color'] }}"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No estados data available</p>
                @endforelse
            </div>
        </div>

        <!-- Age Distribution -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Age Distribution</h3>
            <div class="space-y-3">
                @foreach($ageRanges as $range => $count)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $range }} years</span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-blue-600 dark:bg-blue-500 h-2 rounded-full transition-all" style="width: {{ $totalApplicants > 0 ? ($count / $totalApplicants) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid gap-4 md:grid-cols-2">
        <!-- Gender Distribution -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Gender Distribution</h3>
            <div class="space-y-3">
                @php
                    $genderColors = [
                        'Masculino' => '#3B82F6',
                        'Femenino' => '#EC4899',
                        'Otro' => '#8B5CF6',
                        'No especificado' => '#6B7280',
                    ];
                @endphp
                @forelse($genderStats as $gender)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center gap-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: {{ $genderColors[$gender['genero']] ?? '#6B7280' }}"></div>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $gender['genero'] }}</span>
                            </div>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $gender['count'] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all" style="width: {{ $totalApplicants > 0 ? ($gender['count'] / $totalApplicants) * 100 : 0 }}%; background-color: {{ $genderColors[$gender['genero']] ?? '#6B7280' }}"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No gender data available</p>
                @endforelse
            </div>
        </div>

        <!-- Top Municipalities -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Top 5 Municipalities</h3>
            <div class="space-y-3">
                @forelse($municipiosStats as $municipio)
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $municipio->inmueble_municipio }}</span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $municipio->count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-green-600 dark:bg-green-500 h-2 rounded-full transition-all" style="width: {{ $totalApplicants > 0 ? ($municipio->count / $totalApplicants) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No municipality data available</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Entidades Constructoras (ATC) -->
    <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Entidades Constructoras (ATC) by Applicants</h3>
        <div class="space-y-3">
            @php
                $maxAtcCount = $atcStats->max('count') ?: 1;
                $atcColors = ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#EC4899', '#14B8A6', '#F97316'];
            @endphp
            @forelse($atcStats as $index => $atc)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full" style="background-color: {{ $atcColors[$index % count($atcColors)] }}"></div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $atc['name'] }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ $atc['count'] }}</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="h-2 rounded-full transition-all" style="width: {{ $atc['count'] > 0 ? ($atc['count'] / $maxAtcCount) * 100 : 0 }}%; background-color: {{ $atcColors[$index % count($atcColors)] }}"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">No ATC assignments available</p>
            @endforelse
        </div>
    </div>

    <!-- Charts Row 3 -->
    <div class="grid gap-4 md:grid-cols-2">
        <!-- Applications Timeline (Last 7 Days) -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Applications (Last 7 Days)</h3>
            <div class="flex items-end justify-between h-48 gap-2">
                @foreach($recentByDay as $day)
                    <div class="flex-1 flex flex-col items-center justify-end">
                        @php
                            $maxCount = $recentByDay->max('count') ?: 1;
                            $height = $day['count'] > 0 ? ($day['count'] / $maxCount) * 100 : 5;
                        @endphp
                        <div class="relative w-full flex flex-col items-center">
                            <span class="text-xs font-semibold text-gray-900 dark:text-white mb-1">{{ $day['count'] }}</span>
                            <div class="w-full bg-blue-600 dark:bg-blue-500 rounded-t transition-all hover:bg-blue-700 dark:hover:bg-blue-400" style="height: {{ $height }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $day['date'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Health Statistics -->
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Health Conditions</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800">
                    <div class="flex items-center gap-3">
                        <div class="rounded-full bg-yellow-100 dark:bg-yellow-900/40 p-2">
                            <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">With Disability</span>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $healthStats['discapacidad'] }}</span>
                </div>

                <div class="flex items-center justify-between p-4 rounded-lg bg-pink-50 dark:bg-pink-900/20 border border-pink-200 dark:border-pink-800">
                    <div class="flex items-center gap-3">
                        <div class="rounded-full bg-pink-100 dark:bg-pink-900/40 p-2">
                            <svg class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Pregnancy</span>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $healthStats['embarazo'] }}</span>
                </div>

                <div class="flex items-center justify-between p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                    <div class="flex items-center gap-3">
                        <div class="rounded-full bg-red-100 dark:bg-red-900/40 p-2">
                            <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Chronic Illness</span>
                    </div>
                    <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $healthStats['enfermedad'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
