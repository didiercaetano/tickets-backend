<?php

namespace Database\Seeders;

use App\Models\Box;
use App\Models\Sucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sucursal::all()->each(function ($sucursal) {
            $boxes = [
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'numero' => 1,
                    'activo' => true,
                ],
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'numero' => 2,
                    'activo' => true,
                ],
                [
                    'fk_sucursal_id' => $sucursal->sucursal_id,
                    'numero' => 3,
                    'activo' => true,
                ],
            ];

            Box::insert($boxes);
        });
    }
}
