<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ScoringCriterioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criterios = [
            [
                'nombre' => 'Rango de Ingreso',
                'descripcion' => 'Evalúa el ingreso total del grupo familiar',
                'tipo' => 'rango_ingreso',
                'configuracion' => [
                    'rangos' => [
                        ['min' => 0, 'max' => 2500000, 'puntos' => 20],
                        ['min' => 2500000, 'max' => 5000000, 'puntos' => 15],
                        ['min' => 5000000, 'max' => 7500000, 'puntos' => 10],
                        ['min' => 7500000, 'max' => 10000000, 'puntos' => 5],
                    ],
                ],
                'peso' => 3,
                'activo' => true,
                'orden' => 1,
            ],
            [
                'nombre' => 'Número de Integrantes del Grupo Familiar',
                'descripcion' => 'Puntúa según la cantidad de personas en el grupo familiar',
                'tipo' => 'grupo_familiar',
                'configuracion' => [
                    'rangos' => [
                        ['min' => 1, 'max' => 2, 'puntos' => 5],
                        ['min' => 3, 'max' => 4, 'puntos' => 10],
                        ['min' => 5, 'max' => 6, 'puntos' => 15],
                        ['min' => 7, 'max' => 100, 'puntos' => 20],
                    ],
                ],
                'peso' => 2,
                'activo' => true,
                'orden' => 2,
            ],
            [
                'nombre' => 'Factores de Vulnerabilidad',
                'descripcion' => 'Evalúa condiciones de vulnerabilidad del grupo familiar',
                'tipo' => 'vulnerabilidad',
                'configuracion' => [
                    'discapacidad_puntos' => 15,
                    'embarazo_puntos' => 10,
                    'enfermedad_puntos' => 10,
                    'jefe_hogar_puntos' => 10,
                ],
                'peso' => 3,
                'activo' => true,
                'orden' => 3,
            ],
            [
                'nombre' => 'Documentación Completa',
                'descripcion' => 'Verifica que el postulante tenga toda la documentación requerida',
                'tipo' => 'documentos',
                'configuracion' => [
                    'puntos_max' => 10,
                ],
                'peso' => 1,
                'activo' => true,
                'orden' => 4,
            ],
            [
                'nombre' => 'Condiciones de Salud',
                'descripcion' => 'Evalúa condiciones especiales de salud que requieren atención',
                'tipo' => 'salud',
                'configuracion' => [
                    'discapacidad_puntos' => 10,
                    'embarazo_puntos' => 8,
                    'enfermedad_puntos' => 8,
                    'responsable_cuidados_puntos' => 5,
                ],
                'peso' => 2,
                'activo' => true,
                'orden' => 5,
            ],
            [
                'nombre' => 'Edad del Postulante',
                'descripcion' => 'Puntúa según la edad del postulante principal',
                'tipo' => 'edad',
                'configuracion' => [
                    'rangos' => [
                        ['min' => 18, 'max' => 30, 'puntos' => 8],
                        ['min' => 31, 'max' => 45, 'puntos' => 10],
                        ['min' => 46, 'max' => 60, 'puntos' => 12],
                        ['min' => 61, 'max' => 100, 'puntos' => 15],
                    ],
                ],
                'peso' => 1,
                'activo' => true,
                'orden' => 6,
            ],
        ];

        foreach ($criterios as $criterio) {
            \App\Models\ScoringCriterio::updateOrCreate(
                ['nombre' => $criterio['nombre']],
                $criterio
            );
        }
    }
}
