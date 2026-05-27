<?php

namespace Database\Seeders;

use App\Models\Box;
use App\Models\Commun\User;
use App\Models\Sucursal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sucursal::all()->each(function ($sucursal) {
            $users = User::where('fk_sucursal_id', $sucursal->sucursal_id)->get();
            $boxes = Box::where('fk_sucursal_id', $sucursal->sucursal_id)->get();

            $totalAsignaciones = min($users->count(), $boxes->count());


            for ($index = 0; $index < $totalAsignaciones; $index++) {
                $user = $users[$index];
                $box = $boxes[$index];

                $box->asignaciones()->create([
                    'fk_usuario_id' => $user->pers_id,
                    'fk_ventanilla_id' => $box->ventanilla_id,
                ]);
            }
        });
    }
}
