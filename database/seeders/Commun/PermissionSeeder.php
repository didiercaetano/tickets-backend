<?php

namespace Database\Seeders\Commun;

use App\Enums\Permissions\Admin;
use App\Enums\Permissions\Query;
use App\Enums\Permissions\Personal;
use App\Enums\Permissions\SuperAdmin;
use App\Enums\Role as RoleEnum;
use App\Models\Commun\Permission;
use App\Models\Commun\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = collect([
            RoleEnum::PERSONAL->value => [
                ['name' => Personal::PERSONAL->value, 'label' => Personal::PERSONAL->label()],
            ],
            RoleEnum::SUPER_ADMIN->value => [
                ['name' => SuperAdmin::SUPER_ADMIN->value, 'label' => SuperAdmin::SUPER_ADMIN->label()],
            ],
            RoleEnum::ADMIN->value => [
                ['name' => Admin::ADMIN->value, 'label' => Admin::ADMIN->label()],
            ],
            RoleEnum::CONSULTA->value => [
                ['name' => Query::CONSULTA->value, 'label' => Query::CONSULTA->label()],
            ],
        ]);

        $roles->each(
            fn($permissions) =>
            collect($permissions)->each(
                fn($permission) => Permission::firstOrCreate([
                    'name' => $permission['name'],
                    'label' => $permission['label'],
                    'guard_name' => 'api'
                ])
            )
        );

        $roles->each(
            function ($permissions, $key) {
                Role::firstWhere('name', $key)
                    ->syncPermissions(collect($permissions)->map(
                        fn($permission) => $permission['name']
                    )->toArray());
            }

        );
    }
}
