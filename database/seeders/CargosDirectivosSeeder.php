<?php

namespace Database\Seeders;

use App\Models\CargoDirectivo;
use Illuminate\Database\Seeder;

class CargosDirectivosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cargos = [
            [
                'slug' => 'director',
                'name' => 'Director',
            ],
            [
                'slug' => 'vicedirector',
                'name' => 'Vicedirector',
            ],
            [
                'slug' => 'jefe_area',
                'name' => 'Jefe de Área',
            ],
        ];

        foreach ($cargos as $cargo) {
            CargoDirectivo::create($cargo);
        }
    }
}
