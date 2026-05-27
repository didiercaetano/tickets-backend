<?php

namespace Database\Seeders\Commun;

use App\Models\Commun\System;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $system = System::create([
            'nombre_completo' => 'Sistemas MRE',
            'registrado_el' => now(),
        ]);

        $token = $system->createToken('Sistemas MRE', ['system']);

        $system->update(['api_token' => $token->plainTextToken]);
    }
}
