<?php

namespace Database\Seeders;

use App\Models\CargoDirectivo;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $roleEquipoDirectivo = Role::where('slug', 'equipo_directivo')->first();
        $roleDocente = Role::where('slug', 'docente')->first();
        $rolePreceptor = Role::where('slug', 'preceptor')->first();

        // Get cargo directivo
        $cargoJefeArea = CargoDirectivo::where('slug', 'jefe_area')->first();

        // Create users
        $users = [
            [
                'first_name' => 'María',
                'last_name' => 'González',
                'email' => 'maria.gonzalez@escuela.edu',
                'password' => Hash::make('password123'),
                'dni' => '12345678',
                'role_id' => $roleEquipoDirectivo->id,
                'cargo_directivo_id' => $cargoJefeArea->id,
                'is_active' => true,
            ],
            [
                'first_name' => 'Juan',
                'last_name' => 'Pérez',
                'email' => 'juan.perez@escuela.edu',
                'password' => Hash::make('password123'),
                'dni' => '23456789',
                'role_id' => $roleDocente->id,
                'cargo_directivo_id' => null,
                'is_active' => true,
            ],
            [
                'first_name' => 'Ana',
                'last_name' => 'Martínez',
                'email' => 'ana.martinez@escuela.edu',
                'password' => Hash::make('password123'),
                'dni' => '34567890',
                'role_id' => $rolePreceptor->id,
                'cargo_directivo_id' => null,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::create($userData);
        }

        // Output credentials for reference
        $this->command->info('');
        $this->command->info('=== Sample Users Created ===');
        $this->command->info('');
        $this->command->info('1. Equipo Directivo (Jefe de Área):');
        $this->command->info('   Email: maria.gonzalez@escuela.edu');
        $this->command->info('   Password: password123');
        $this->command->info('');
        $this->command->info('2. Docente:');
        $this->command->info('   Email: juan.perez@escuela.edu');
        $this->command->info('   Password: password123');
        $this->command->info('');
        $this->command->info('3. Preceptor:');
        $this->command->info('   Email: ana.martinez@escuela.edu');
        $this->command->info('   Password: password123');
        $this->command->info('');
    }
}
