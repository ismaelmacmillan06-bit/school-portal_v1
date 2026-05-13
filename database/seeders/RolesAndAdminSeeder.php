<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // CREAR ROLES
        $adminRole = Role::firstOrCreate([
            'name' => 'Admin'
        ]);

        $academicRole = Role::firstOrCreate([
            'name' => 'Consultor Academico'
        ]);

        $digitalRole = Role::firstOrCreate([
            'name' => 'Consultor Digital'
        ]);

        // CREAR USUARIO ADMIN
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@licenciasmaccas.com'
            ],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123')
            ]
        );

        // ASIGNAR ROL
        $admin->assignRole($adminRole);
    }
}