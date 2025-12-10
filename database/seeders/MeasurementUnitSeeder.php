<?php

namespace Database\Seeders;

use App\Models\MeasurementUnit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MeasurementUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Metros', 'symbol' => 'm', 'description' => 'Unidad de medida de longitud'],
            ['name' => 'Metros cuadrados', 'symbol' => 'm²', 'description' => 'Unidad de medida de superficie'],
            ['name' => 'Metros cúbicos', 'symbol' => 'm³', 'description' => 'Unidad de medida de volumen'],
            ['name' => 'Kilogramos', 'symbol' => 'kg', 'description' => 'Unidad de medida de masa'],
            ['name' => 'Gramos', 'symbol' => 'g', 'description' => 'Unidad de medida de masa'],
            ['name' => 'Litros', 'symbol' => 'L', 'description' => 'Unidad de medida de capacidad'],
            ['name' => 'Unidades', 'symbol' => 'un', 'description' => 'Unidad de conteo'],
            ['name' => 'Piezas', 'symbol' => 'pz', 'description' => 'Unidad de conteo de piezas'],
            ['name' => 'Cajas', 'symbol' => 'cj', 'description' => 'Unidad de empaque'],
            ['name' => 'Bolsas', 'symbol' => 'bs', 'description' => 'Unidad de empaque'],
            ['name' => 'Rollos', 'symbol' => 'rl', 'description' => 'Unidad de empaque en rollo'],
            ['name' => 'Galones', 'symbol' => 'gal', 'description' => 'Unidad de medida de volumen'],
            ['name' => 'Horas', 'symbol' => 'h', 'description' => 'Unidad de medida de tiempo'],
            ['name' => 'Días', 'symbol' => 'd', 'description' => 'Unidad de medida de tiempo'],
        ];

        foreach ($units as $unit) {
            MeasurementUnit::create($unit);
        }
    }
}
