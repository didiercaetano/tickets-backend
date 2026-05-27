<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Sucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sucursal::all()->each(function ($sucursal) {
            $services = [
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'nombre' => 'Apostilla',
                    'codigo' => 'APOS',
                    'activo' => true,
                    'emoji' => '🌎'
                ],
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'nombre' => 'Legalización',
                    'codigo' => 'LEGA',
                    'activo' => true,
                    'emoji' => '📑'
                ],
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'nombre' => 'Poderes y Vivencias',
                    'codigo' => 'PYV',
                    'activo' => true,
                    'emoji' => '✒️'
                ],
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'nombre' => 'Devoluciones',
                    'codigo' => 'DEV',
                    'activo' => true,
                    'emoji' => '📤'
                ],
            ];

            Service::insert($services);
        });
    }
}
