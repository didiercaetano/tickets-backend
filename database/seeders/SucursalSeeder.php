<?php

namespace Database\Seeders;

use App\Models\Sucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SucursalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sucursales = [
            [
                'sucursal_id' => 1022,
                'nombre' => 'UNIDAD DE SISTEMAS INFORMATICOS',
            ],
            [
                'sucursal_id' => 7022,
                'nombre' => 'UNIDAD DE APOSTILLA Y LEGALIZACIONES',
            ],
        ];

        Sucursal::insert($sucursales);
    }
}
