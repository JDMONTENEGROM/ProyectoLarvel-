<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear caché de roles y permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ============================================
        // CREAR PERMISOS
        // ============================================

        // Permisos de Incapacidades
        Permission::create(['name' => 'crear incapacidades']);
        Permission::create(['name' => 'leer incapacidades']);
        Permission::create(['name' => 'actualizar incapacidades']);
        Permission::create(['name' => 'eliminar incapacidades']);

        // Permisos de Usuarios/Colaboradores
        Permission::create(['name' => 'crear colaboradores']);
        Permission::create(['name' => 'leer colaboradores']);
        Permission::create(['name' => 'actualizar colaboradores']);
        Permission::create(['name' => 'eliminar colaboradores']);

        // Permisos de Aprobación
        Permission::create(['name' => 'aprobar incapacidades']);
        Permission::create(['name' => 'rechazar incapacidades']);

        // Permisos de Reportes
        Permission::create(['name' => 'ver reportes']);
        Permission::create(['name' => 'exportar datos']);

        // ============================================
        // CREAR ROLES Y ASIGNAR PERMISOS
        // ============================================

        // ROL 1: VISITANTE (Solo lectura)
        $visitante = Role::create(['name' => 'visitante']);
        $visitante->givePermissionTo([
            'leer incapacidades',
            'leer colaboradores',
        ]);

        // ROL 2: COLABORADOR (Crear, Leer, Actualizar)
        $colaborador = Role::create(['name' => 'colaborador']);
        $colaborador->givePermissionTo([
            'crear incapacidades',
            'leer incapacidades',
            'actualizar incapacidades',
            'leer colaboradores',
        ]);

        // ROL 3: ADMINISTRADOR (CRUD completo + gestión de usuarios)
        $admin = Role::create(['name' => 'administrador']);
        $admin->givePermissionTo([
            'crear incapacidades',
            'leer incapacidades',
            'actualizar incapacidades',
            'eliminar incapacidades',

            'crear colaboradores',
            'leer colaboradores',
            'actualizar colaboradores',
            'eliminar colaboradores',

            'aprobar incapacidades',
            'rechazar incapacidades',

            'ver reportes',
            'exportar datos',
        ]);

        // ============================================
        // CREAR USUARIOS DE PRUEBA
        // ============================================

        // Usuario Administrador
        $userAdmin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@empresa.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $userAdmin->assignRole('administrador');

        // Usuario Colaborador
        $userColaborador = User::create([
            'name' => 'Juan Colaborador',
            'email' => 'colaborador@empresa.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $userColaborador->assignRole('colaborador');

        // Usuario Visitante
        $userVisitante = User::create([
            'name' => 'María Visitante',
            'email' => 'visitante@empresa.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $userVisitante->assignRole('visitante');
    }
}
