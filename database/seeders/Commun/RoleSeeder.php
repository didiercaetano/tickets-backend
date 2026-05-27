<?php

namespace Database\Seeders\Commun;

use App\Models\Commun\Role;
use App\Enums\Role as RoleEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            [
                'guard_name' => 'api',
                'name' => RoleEnum::PERSONAL->value,
                'label' => RoleEnum::PERSONAL->label(),
                'description' => 'Este es el rol por defecto de todos los usuarios de la entidad.'
            ],
            [
                'guard_name' => 'api',
                'name' => RoleEnum::SUPER_ADMIN->value,
                'label' => RoleEnum::SUPER_ADMIN->label(),
                'description' => 'Permite al usuario contar con permisos especiales sobre todos los módulos del sistema.'
            ],
            [
                'guard_name' => 'api',
                'name' => RoleEnum::ADMIN->value,
                'label' => RoleEnum::ADMIN->label(),
                'description' => 'Permite al usuario contar con permisos especiales sobre todos los módulos del sistema.'
            ],
            [
                'guard_name' => 'api',
                'name' => RoleEnum::CONSULTA->value,
                'label' => RoleEnum::CONSULTA->label(),
                'description' => 'Permite al usuario realizar operaciones de lectura sobre todos los módulos del sistema.'
            ]
        ];

        Role::insert($roles);
    }
}
