<?php

namespace Database\Seeders\Commun;

use App\Enums\Permissions\Query;
use App\Enums\Permissions\SuperAdmin;
use App\Models\Commun\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios = [
            [
                'pers_id' => 2162,
                'fk_sucursal_id' => 1022,
                'usuario' => 'marcev',
                'nombre_completo' => 'ARCE VALDIVIA MARCO ANTONIO',
                'correo_electronico' => 'marcev@rree.gob.bo',
                'activo' => true,
                'registrado_el' => now(),
                'es_desarrollador' => true
            ],
            [
                'pers_id' => 2191,
                'fk_sucursal_id' => 1022,
                'usuario' => 'dcaetano',
                'nombre_completo' => 'CAETANO CHUQUIMIA DIDIER RODRIGO',
                'correo_electronico' => 'dcaetano@rree.gob.bo',
                'activo' => true,
                'registrado_el' => now(),
                'es_desarrollador' => true
            ],
            [
                'pers_id' => 2499,
                'fk_sucursal_id' => 7022,
                'usuario' => 'iillanes',
                'nombre_completo' => 'ILLANES ARTEAGA INGRID TABATA',
                'correo_electronico' => 'iillanes@rree.gob.bo',
                'activo' => true,
                'registrado_el' => now(),
                'es_desarrollador' => false
            ],
        ];

        User::insert($usuarios);

        User::where('pers_id', 2162)
            ->first()
            ->syncPermissions(SuperAdmin::SUPER_ADMIN->value);

        User::where('pers_id', 2191)
            ->first()
            ->syncPermissions(Query::CONSULTA->value);
    }
}
