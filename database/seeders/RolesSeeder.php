<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'slug' => 'equipo_directivo',
                'name' => 'Equipo Directivo',
            ],
            [
                'slug' => 'docente',
                'name' => 'Docente',
            ],
            [
                'slug' => 'preceptor',
                'name' => 'Preceptor',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
