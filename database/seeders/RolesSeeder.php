<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $roles = [
            'admin',        // Administrador
            'supervisor',   // Supervisor (solo lectura)
            'coordinador',  // Coordinador de región
            'delegado',     // Delegado o Secretario General Delegacional
            'agremiado',    // Agremiado o miembro de la delegación
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
    }
}
